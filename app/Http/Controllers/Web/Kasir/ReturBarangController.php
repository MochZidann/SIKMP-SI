<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ReturBarang;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturBarangController extends Controller
{
    /**
     * Tampilkan halaman utama Retur Barang dengan filter dan KPI
     */
    public function index(Request $request)
    {
        $query = ReturBarang::with(['cashier', 'product', 'sale'])->latest();

        // Filter Pencarian
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter Solusi (Refund / Tukar Barang)
        if ($solution = $request->get('solution_type')) {
            $query->where('solution_type', $solution);
        }

        // Filter Alasan
        if ($reason = $request->get('reason')) {
            $query->where('reason', $reason);
        }

        // Filter Tanggal
        if ($from = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $items = $query->paginate(15)->withQueryString();

        // KPI Ringkasan
        $totalRetur = ReturBarang::count();
        $totalRefund = ReturBarang::where('solution_type', 'REFUND_TUNAI')->sum('refund_amount');
        $totalQty = ReturBarang::sum('qty');
        $todayRetur = ReturBarang::whereDate('created_at', date('Y-m-d'))->count();

        // 20 Transaksi Terakhir untuk dropdown cepat
        $recentSales = Sale::select('id', 'transactionId', 'total', 'created_at')
            ->latest()
            ->take(20)
            ->get();

        return view('kasir.retur-barang', compact(
            'items',
            'totalRetur',
            'totalRefund',
            'totalQty',
            'todayRetur',
            'recentSales'
        ));
    }

    /**
     * AJAX: Ambil daftar produk dari transaksi yang dipilih
     */
    public function getSaleItems($saleId)
    {
        $sale = Sale::with('items')->find($saleId);
        if (!$sale) {
            return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json([
            'transactionId' => $sale->transactionId,
            'items' => $sale->items->map(function ($i) {
                return [
                    'id' => $i->id,
                    'productId' => $i->productId,
                    'productName' => $i->productName,
                    'unitPrice' => (int)$i->unitPrice,
                    'quantity' => (int)$i->quantity,
                    'lineTotal' => (int)$i->lineTotal,
                ];
            }),
        ]);
    }

    /**
     * Simpan proses retur barang
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id'        => 'nullable|integer',
            'transaction_id' => 'nullable|string|max:100',
            'product_id'     => 'nullable|integer',
            'product_name'   => 'required|string|max:255',
            'qty'            => 'required|integer|min:1',
            'unit_price'     => 'required|integer|min:0',
            'solution_type'  => 'required|in:REFUND_TUNAI,TUKAR_BARANG',
            'reason'         => 'required|string',
            'stock_action'   => 'required|in:RESTOCK,DISCARD_RUSAK',
            'notes'          => 'nullable|string|max:500',
        ]);

        $authUser = session('auth_user');
        $nowMs = (int)(microtime(true) * 1000);

        // Hitung nominal refund
        $refundAmount = ($validated['solution_type'] === 'REFUND_TUNAI')
            ? ($validated['qty'] * $validated['unit_price'])
            : 0;

        // Generate Kode Retur: RTR-YYMMDD-XXX
        $countToday = ReturBarang::whereDate('created_at', date('Y-m-d'))->count() + 1;
        $code = 'RTR-' . date('ymd') . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        try {
            // 1. Simpan Record Retur
            $retur = ReturBarang::create([
                'code'           => $code,
                'sale_id'        => $validated['sale_id'] ?? null,
                'transaction_id' => $validated['transaction_id'] ?? '-',
                'product_id'     => $validated['product_id'] ?? null,
                'product_name'   => $validated['product_name'],
                'qty'            => $validated['qty'],
                'unit_price'     => $validated['unit_price'],
                'refund_amount'  => $refundAmount,
                'solution_type'  => $validated['solution_type'],
                'reason'         => $validated['reason'],
                'stock_action'   => $validated['stock_action'],
                'status'         => 'SELESAI',
                'notes'          => $validated['notes'] ?? null,
                'user_id'        => $authUser['id'] ?? null,
            ]);

            // 2. Efek ke Stok Barang
            $productId = $validated['product_id'] ?? null;
            if ($productId) {
                $product = Product::find($productId);
                if ($product) {
                    // Jika barang masih layak & direstock -> kembalikan ke stok
                    if ($validated['stock_action'] === 'RESTOCK') {
                        $product->increment('stock', $validated['qty']);

                        StockMovement::create([
                            'productId'        => $product->id,
                            'userId'           => $authUser['id'] ?? 1,
                            'type'             => 'RESTOCK',
                            'quantityDelta'    => $validated['qty'],
                            'note'             => "Retur Masuk Kembali ({$code}) - {$validated['reason']}",
                            'isSynced'         => false,
                            'createdAtEpochMs' => $nowMs,
                        ]);
                    }

                    // Jika opsi Tukar Barang -> stok barang pengganti berkurang 1
                    if ($validated['solution_type'] === 'TUKAR_BARANG') {
                        $product->decrement('stock', $validated['qty']);

                        StockMovement::create([
                            'productId'        => $product->id,
                            'userId'           => $authUser['id'] ?? 1,
                            'type'             => 'SALE',
                            'quantityDelta'    => -$validated['qty'],
                            'note'             => "Tukar Barang Retur ({$code}) - Barang Pengganti",
                            'isSynced'         => false,
                            'createdAtEpochMs' => $nowMs,
                        ]);
                    }
                }
            }

            // 3. Catat Audit Log
            if (isset($authUser['id'])) {
                AuditLog::log(
                    $authUser['id'],
                    'CREATE',
                    'retur_barang',
                    $retur->id,
                    "Retur {$code}: {$retur->product_name} x{$retur->qty} ({$retur->solution_type})"
                );
            }

            DB::commit();

            return redirect()->route('kasir.retur-barang.index')
                ->with('success', "Retur barang berhasil diproses! Kode: {$code}");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', "Gagal memproses retur: " . $e->getMessage());
        }
    }

    /**
     * Hapus riwayat retur
     */
    public function destroy($id)
    {
        $retur = ReturBarang::findOrFail($id);
        $authUser = session('auth_user');

        if (isset($authUser['id'])) {
            AuditLog::log($authUser['id'], 'DELETE', 'retur_barang', $retur->id, "Hapus riwayat retur {$retur->code}");
        }

        $retur->delete();

        return redirect()->route('kasir.retur-barang.index')->with('success', 'Data retur berhasil dihapus.');
    }
}
