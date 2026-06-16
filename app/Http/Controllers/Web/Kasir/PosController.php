<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Show POS page — all cart logic handled by Alpine.js on the frontend.
     */
    public function index()
    {
        return view('kasir.pos');
    }

    /**
     * Return JSON of all products with stock > 0, grouped by category.
     */
    public function getProducts()
    {
        $products = Product::where('stock', '>', 0)
            ->select('id', 'barcode', 'name', 'category', 'category_id', 'price', 'stock', 'imagePath')
            ->orderBy('name')
            ->get();

        // Group by category name
        $grouped = $products->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category ?: 'Tanpa Kategori',
                'products' => $items->values(),
            ];
        })->values();

        return response()->json([
            'categories' => $grouped,
            'all' => $products,
        ]);
    }

    /**
     * Validate a promo code.
     */
    public function validatePromo(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $promo = Promo::where('code', $request->code)->first();

        if (!$promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak ditemukan.'], 404);
        }

        $nowMs = (int)(microtime(true) * 1000);

        // Auto-deactivate if expired
        if ($promo->validUntilEpochMs < $nowMs) {
            if ($promo->isActive) {
                $promo->update(['isActive' => false]);
            }
            return response()->json(['valid' => false, 'message' => 'Kode promo sudah kadaluarsa.'], 422);
        }

        if (!$promo->isActive) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak aktif.'], 422);
        }

        return response()->json([
            'valid'           => true,
            'message'         => 'Promo berhasil diterapkan!',
            'code'            => $promo->code,
            'name'            => $promo->name,
            'discountPercent' => (float)$promo->discountPercent,
        ]);
    }

    /**
     * Process the sale transaction.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'items'         => 'required|array|min:1',
            'items.*.productId' => 'required|integer|exists:products,id',
            'items.*.qty'   => 'required|integer|min:1',
            'paymentMethod' => 'required|string|in:TUNAI,QRIS',
            'promoCode'     => 'nullable|string',
            'amountPaid'    => 'nullable|integer|min:0',
        ]);

        $authUser = session('auth_user');
        $data     = $request->all();

        try {
            $result = DB::transaction(function () use ($data, $authUser) {
                // 1. Load settings
                $settings       = Setting::first();
                $taxPercent     = $settings ? (float)$settings->taxPercent : 0;
                $globalDiscPct  = $settings ? (float)$settings->discountPercent : 0;

                // 2. Load and validate products
                $productIds = collect($data['items'])->pluck('productId');
                $products   = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

                $saleItemsData = [];
                $subtotal      = 0;

                foreach ($data['items'] as $item) {
                    $product = $products->get($item['productId']);

                    if (!$product) {
                        throw new \Exception("Produk dengan ID {$item['productId']} tidak ditemukan.");
                    }

                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok {$product->name} tidak cukup. Tersedia: {$product->stock}");
                    }

                    $lineTotal = $product->price * $item['qty'];
                    $subtotal += $lineTotal;

                    $saleItemsData[] = [
                        'productId'   => $product->id,
                        'productName' => $product->name,
                        'unitPrice'   => $product->price,
                        'quantity'    => $item['qty'],
                        'lineTotal'   => $lineTotal,
                    ];
                }

                // 3. Calculate discounts
                $globalDiscount = (int)floor($subtotal * $globalDiscPct / 100);

                $promoDiscount  = 0;
                $promoCode      = null;
                if (!empty($data['promoCode'])) {
                    $promo = Promo::where('code', $data['promoCode'])
                        ->where('isActive', true)
                        ->first();

                    $nowMs = (int)(microtime(true) * 1000);
                    if ($promo && $promo->validUntilEpochMs >= $nowMs) {
                        if ($promo->promoType === 'PRODUCT') {
                            $targetItem = collect($data['items'])->firstWhere('productId', $promo->productId);
                            if ($targetItem) {
                                $product = $products->get($promo->productId);
                                if ($product) {
                                    $lineTotal = $product->price * $targetItem['qty'];
                                    $promoDiscount = (int)floor($lineTotal * (float)$promo->discountPercent / 100);
                                    $promoCode     = $promo->code;
                                }
                            }
                        } else {
                            if ($subtotal >= ($promo->minimumPurchase ?? 0)) {
                                $promoDiscount = (int)floor($subtotal * (float)$promo->discountPercent / 100);
                                $promoCode     = $promo->code;
                            }
                        }
                    }
                }

                $totalDiscount = $globalDiscount + $promoDiscount;

                // 4. Calculate tax and total
                $afterDiscount = $subtotal - $totalDiscount;
                $tax           = (int)floor($afterDiscount * $taxPercent / 100);
                $total         = $afterDiscount + $tax;

                // 5. Generate transaction ID (Format: TRX-YYMMDD-WXXXX based on today's web sales count)
                // We use createdAtEpochMs (always populated) instead of created_at (null for Android-synced records)
                // Prefix 'W' distinguishes web-created IDs from Android-created IDs to prevent collisions
                $todayStartMs = (int)\Carbon\Carbon::today('Asia/Jakarta')->getPreciseTimestamp(3);
                $todayEndMs   = (int)\Carbon\Carbon::tomorrow('Asia/Jakarta')->getPreciseTimestamp(3) - 1;
                $todayCount = Sale::whereBetween('createdAtEpochMs', [$todayStartMs, $todayEndMs])
                    ->where('transactionId', 'like', 'TRX-%-W%')
                    ->count();
                $sequence = $todayCount + 1;
                $transactionId = 'TRX-' . \Carbon\Carbon::now('Asia/Jakarta')->format('Ymd') . '-W' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

                // 6. Create Sale
                $sale = Sale::create([
                    'transactionId'    => $transactionId,
                    'cashierId'        => $authUser['id'],
                    'subtotal'         => $subtotal,
                    'discount'         => $totalDiscount,
                    'tax'              => $tax,
                    'total'            => $total,
                    'paymentMethod'    => $data['paymentMethod'],
                    'status'           => 'SUCCESS',
                    'isSynced'         => false,
                    'createdAtEpochMs' => (int)(microtime(true) * 1000),
                ]);

                // 7. Create SaleItems, deduct stock, create StockMovements
                foreach ($saleItemsData as $itemData) {
                    SaleItem::create(array_merge($itemData, ['saleId' => $sale->id]));

                    // Deduct stock
                    Product::where('id', $itemData['productId'])
                        ->decrement('stock', $itemData['quantity']);

                    // Stock movement
                    StockMovement::create([
                        'productId'        => $itemData['productId'],
                        'userId'           => $authUser['id'],
                        'type'             => 'SALE',
                        'quantityDelta'    => -$itemData['quantity'],
                        'note'             => "Penjualan {$transactionId}",
                        'isSynced'         => false,
                        'createdAtEpochMs' => (int)(microtime(true) * 1000),
                    ]);
                }

                // 8. Audit log
                AuditLog::log(
                    $authUser['id'],
                    'CREATE',
                    'sale',
                    $sale->id,
                    "Transaksi {$transactionId} total Rp " . number_format($total, 0, ',', '.')
                );

                $amountPaid = $data['amountPaid'] ?? $total;
                $change     = max(0, $amountPaid - $total);

                return [
                    'sale'          => $sale,
                    'items'         => $saleItemsData,
                    'subtotal'      => $subtotal,
                    'globalDiscount'=> $globalDiscount,
                    'promoDiscount' => $promoDiscount,
                    'promoCode'     => $promoCode,
                    'tax'           => $tax,
                    'total'         => $total,
                    'amountPaid'    => $amountPaid,
                    'change'        => $change,
                    'transactionId' => $transactionId,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'data'    => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Return receipt data as JSON.
     */
    public function receipt($sale)
    {
        $sale = Sale::with('items', 'cashier')->findOrFail($sale);
        $settings = Setting::first();

        return response()->json([
            'sale'     => $sale,
            'settings' => $settings,
        ]);
    }
}
