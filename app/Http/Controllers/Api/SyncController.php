<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Member;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\AuditLog;
use App\Models\Promo;
use App\Models\Category;

class SyncController extends Controller
{
    // 1. Sinkronisasi Users
    public function syncUsers(Request $request)
    {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $user = null;
            if ($id) {
                $user = User::find($id);
            }
            if (!$user && isset($data['username'])) {
                $user = User::where('username', $data['username'])->first();
            }
            if (!$user) {
                $user = new User();
            }

            if ($id) $user->id = $id;
            $user->username = $data['username'] ?? $user->username ?? '';
            $user->name = $data['name'] ?? $user->name ?? '';
            $user->passwordHash = $data['password_hash'] ?? $data['passwordHash'] ?? $user->passwordHash ?? '';
            $user->salt = $data['salt'] ?? $user->salt ?? '';
            $user->role = $data['role'] ?? $user->role ?? 'cashier';
            $user->isActive = $data['is_active'] ?? $data['isActive'] ?? $user->isActive ?? 1;
            $user->needsPasswordReset = $data['needs_password_reset'] ?? $data['needsPasswordReset'] ?? $user->needsPasswordReset ?? 0;
            $user->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $user->createdAtEpochMs ?? (int)(microtime(true) * 1000);
            $user->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 2. Sinkronisasi Members
    public function syncMembers(Request $request)
    {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $member = null;
            if ($id) {
                $member = Member::find($id);
            }
            if (!$member && (isset($data['member_no']) || isset($data['memberNo']))) {
                $member = Member::where('memberNo', $data['member_no'] ?? $data['memberNo'])->first();
            }
            if (!$member) {
                $member = new Member();
            }

            if ($id) $member->id = $id;
            $member->memberNo = $data['member_no'] ?? $data['memberNo'] ?? $member->memberNo ?? '';
            $member->name = $data['name'] ?? $member->name ?? '';
            $member->phone = $data['phone'] ?? $member->phone ?? null;
            $member->address = $data['address'] ?? $member->address ?? null;
            $member->isActive = $data['is_active'] ?? $data['isActive'] ?? $member->isActive ?? 1;
            $member->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $member->createdAtEpochMs ?? (int)(microtime(true) * 1000);
            $member->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 3. Sinkronisasi Products
    public function syncProducts(Request $request)
    {
        $dataList = $request->json()->all();

        // Support single object or array
        if (!isset($dataList[0])) {
            $dataList = [$dataList];
        }

        $results = [];

        DB::beginTransaction();
        try {
            foreach ($dataList as $data) {
                $id = $data['id'] ?? null;
                $barcode = $data['barcode'] ?? null;
                $name = $data['name'] ?? '';

                $product = null;
                if (!empty($barcode)) {
                    $product = Product::where('barcode', $barcode)->first();
                }
                if (!$product && !empty($name)) {
                    $product = Product::where('name', $name)->first();
                }
                if (!$product && $id) {
                    $product = Product::find($id);
                }
                if (!$product) {
                    $product = new Product();
                }

                $product->barcode = $barcode ?: $product->barcode;
                $product->name = $name ?: $product->name;
                
                // Set category and category_id
                $categoryName = $data['category'] ?? $product->category ?? '';
                $product->category = $categoryName;
                if (!empty($categoryName)) {
                    $cat = Category::firstOrCreate([
                        'name' => $categoryName
                    ], [
                        'createdAtEpochMs' => (int)(microtime(true) * 1000),
                        'isSynced' => false
                    ]);
                    $product->category_id = $cat->id;
                } else {
                    $product->category_id = null;
                }

                $product->price = $data['price'] ?? $product->price ?? 0;
                $product->stock = $data['stock'] ?? $product->stock ?? 0;
                $product->minimumStock = $data['minimum_stock'] ?? $data['minimumStock'] ?? $product->minimumStock ?? 0;
                $product->expiredDateEpochMs = $data['expired_date_epoch_ms'] ?? $data['expiredDateEpochMs'] ?? $product->expiredDateEpochMs ?? null;

                // Handle image: prefer Base64 upload, otherwise keep existing path
                $base64 = $data['imageBase64'] ?? $data['image_base64'] ?? null;
                if (!empty($base64)) {
                    try {
                        $imageDecoded = base64_decode($base64);
                        if ($imageDecoded !== false && strlen($imageDecoded) > 0) {
                            // Delete old image if exists
                            if ($product->imagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->imagePath)) {
                                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->imagePath);
                            }
                            $fileName = 'products/' . ($product->id ?? uniqid()) . '_' . time() . '.jpg';
                            \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $imageDecoded);
                            $product->imagePath = $fileName;
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Failed to decode sync image: " . $e->getMessage());
                    }
                } elseif (isset($data['image_path']) || isset($data['imagePath'])) {
                    $clientImagePath = $data['image_path'] ?? $data['imagePath'] ?? null;
                    if ($clientImagePath
                        && !str_starts_with($clientImagePath, '/')
                        && !str_starts_with($clientImagePath, 'http')
                        && $clientImagePath !== 'null'
                    ) {
                        $product->imagePath = $clientImagePath;
                    }
                }

                $product->purchasePrice = $data['purchase_price'] ?? $data['purchasePrice'] ?? $product->purchasePrice ?? 0;
                $product->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $product->createdAtEpochMs ?? (int)(microtime(true) * 1000);
                $product->save();

                $results[] = [
                    'local_id' => $id,
                    'server_id' => $product->id,
                    'image_path' => $product->imagePath,
                    'image_url' => $product->imagePath ? asset('storage/' . $product->imagePath) : null
                ];
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error("syncProducts error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }

        return response()->json([
            'status' => 'success',
            'results' => $results
        ]);
    }

    // 4. Sinkronisasi Stock Movements
    public function syncStockMovements(Request $request)
    {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $movement = null;
            if ($id) {
                $movement = StockMovement::find($id);
            }
            if (!$movement) {
                $movement = new StockMovement();
            }

            if ($id) $movement->id = $id;
            $movement->productId = $data['product_id'] ?? $data['productId'] ?? $movement->productId ?? 0;
            $movement->userId = $data['user_id'] ?? $data['userId'] ?? $movement->userId ?? null;
            $movement->type = $data['type'] ?? $movement->type ?? '';
            $movement->quantityDelta = $data['quantity_delta'] ?? $data['quantityDelta'] ?? $movement->quantityDelta ?? 0;
            $movement->note = $data['note'] ?? $movement->note ?? null;
            $movement->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $movement->createdAtEpochMs ?? (int)(microtime(true) * 1000);
            $movement->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 5. Sinkronisasi Sales & Items (Penjualan)
    public function syncSales(Request $request)
    {
        $dataList = $request->json()->all();
        DB::beginTransaction();
        try {
            foreach ($dataList as $data) {
                $id = $data['id'] ?? null;
                $sale = null;
                if ($id) {
                    $sale = Sale::find($id);
                }
                if (!$sale && (isset($data['transaction_id']) || isset($data['transactionId']))) {
                    $sale = Sale::where('transactionId', $data['transaction_id'] ?? $data['transactionId'])->first();
                }
                if (!$sale) {
                    $sale = new Sale();
                }

                if ($id) $sale->id = $id;
                $sale->transactionId = $data['transaction_id'] ?? $data['transactionId'] ?? $sale->transactionId ?? '';
                $sale->cashierId = $data['cashier_id'] ?? $data['cashierId'] ?? $sale->cashierId ?? null;
                $sale->subtotal = $data['sub_total'] ?? $data['subtotal'] ?? $sale->subtotal ?? 0;
                $sale->discount = $data['discount'] ?? $sale->discount ?? 0;
                $sale->tax = $data['tax'] ?? $sale->tax ?? 0;
                $sale->total = $data['total'] ?? $sale->total ?? 0;
                $sale->paymentMethod = $data['payment_method'] ?? $data['paymentMethod'] ?? $sale->paymentMethod ?? 'TUNAI';
                $sale->status = $data['status'] ?? $sale->status ?? 'SUCCESS';
                $sale->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $sale->createdAtEpochMs ?? (int)(microtime(true) * 1000);
                $sale->save();

                if (isset($data['items'])) {
                    $sale->items()->delete();
                    foreach ($data['items'] as $item) {
                        $saleItem = new SaleItem();
                        if (isset($item['id'])) {
                            $saleItem->id = $item['id'];
                        }
                        $saleItem->saleId = $sale->id;
                        $saleItem->productId = $item['product_id'] ?? $item['productId'] ?? null;
                        $saleItem->productName = $item['product_name'] ?? $item['productName'] ?? '';
                        $saleItem->unitPrice = $item['unit_price'] ?? $item['unitPrice'] ?? 0;
                        $saleItem->quantity = $item['quantity'] ?? 0;
                        $saleItem->lineTotal = $item['line_total'] ?? $item['lineTotal'] ?? 0;
                        $saleItem->save();
                    }
                }
            }
            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 6. Sinkronisasi Settings (Profile Koperasi)
    public function syncSettings(Request $request)
    {
        $data = $request->json()->all();
        if (empty($data)) {
            return response()->json(['status' => 'success']);
        }
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'koperasiName'     => $data['koperasi_name'] ?? $data['koperasiName'] ?? '',
                'koperasiAddress'  => $data['koperasi_address'] ?? $data['koperasiAddress'] ?? '',
                'koperasiPhone'    => $data['koperasi_phone'] ?? $data['koperasiPhone'] ?? '',
                'taxPercent'       => $data['tax_percent'] ?? $data['taxPercent'] ?? 0.0,
                'discountPercent'  => $data['discount_percent'] ?? $data['discountPercent'] ?? 0.0,
                'shuParameter'     => $data['shu_parameter'] ?? $data['shuParameter'] ?? 0.0,
                'latitude'         => $data['latitude'] ?? null,
                'longitude'        => $data['longitude'] ?? null,
                'updatedAtEpochMs' => $data['updated_at_epoch_ms'] ?? $data['updatedAtEpochMs'] ?? null,
            ]
        );
        return response()->json(['status' => 'success']);
    }

    // 7. Sinkronisasi Audit Logs
    public function syncAuditLogs(Request $request)
    {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $log = null;
            if ($id) {
                $log = AuditLog::find($id);
            }
            if (!$log) {
                $log = new AuditLog();
            }

            if ($id) $log->id = $id;
            $log->userId = $data['user_id'] ?? $data['userId'] ?? $log->userId ?? null;
            $log->action = $data['action'] ?? $log->action ?? '';
            $log->entity = $data['entity'] ?? $log->entity ?? '';
            $log->entityId = $data['entity_id'] ?? $data['entityId'] ?? $log->entityId ?? null;
            $log->detail = $data['detail'] ?? $log->detail ?? null;
            $log->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? $log->createdAtEpochMs ?? (int)(microtime(true) * 1000);
            $log->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 8. Sinkronisasi Promos
    public function syncPromos(Request $request)
    {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $promo = null;
            if ($id) {
                $promo = Promo::find($id);
            }
            if (!$promo && isset($data['code'])) {
                $promo = Promo::where('code', $data['code'])->first();
            }
            if (!$promo) {
                $promo = new Promo();
            }

            if ($id) $promo->id = $id;
            $promo->code = $data['code'] ?? $promo->code ?? '';
            $promo->name = $data['name'] ?? $promo->name ?? '';
            $promo->description = $data['description'] ?? $promo->description ?? null;
            $promo->discountPercent = $data['discount_percent'] ?? $data['discountPercent'] ?? $promo->discountPercent ?? 0.0;
            $promo->validUntilEpochMs = $data['valid_until_epoch_ms'] ?? $data['validUntilEpochMs'] ?? $promo->validUntilEpochMs ?? 0;
            $promo->isActive = $data['is_active'] ?? $data['isActive'] ?? $promo->isActive ?? 1;
            $promo->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 9. Sinkronisasi Categories
    public function syncCategories(Request $request)
    {
        $dataList = $request->json()->all();

        if (empty($dataList)) {
            return response()->json(['status' => 'success', 'results' => []]);
        }

        $results = [];

        DB::beginTransaction();
        try {
            foreach ($dataList as $data) {
                $id = $data['id'] ?? null;
                $name = $data['name'] ?? '';

                if (empty($name)) continue;

                $category = Category::where('name', $name)->first();
                if (!$category && $id) {
                    $category = Category::find($id);
                }
                if (!$category) {
                    $category = new Category();
                }

                $category->name = $name;
                $category->isSynced = true;
                $category->createdAtEpochMs = $data['created_at_epoch_ms'] ?? $data['createdAtEpochMs'] ?? (int)(microtime(true) * 1000);
                $category->save();

                $results[] = [
                    'local_id' => $id,
                    'server_id' => $category->id,
                    'name' => $category->name,
                    'createdAtEpochMs' => $category->createdAtEpochMs
                ];
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error("syncCategories error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }

        return response()->json([
            'status' => 'success',
            'results' => $results
        ]);
    }

    // 10. Hapus User
    public function deleteUser($username)
    {
        User::where('username', $username)->delete();
        return response()->json(['status' => 'success']);
    }

    // 11. Hapus Member
    public function deleteMember($memberNo)
    {
        Member::where('memberNo', $memberNo)->delete();
        return response()->json(['status' => 'success']);
    }

    // 12. Hapus Product
    public function deleteProduct($barcodeOrName)
    {
        Product::where('barcode', $barcodeOrName)
            ->orWhere('name', $barcodeOrName)
            ->delete();
        return response()->json(['status' => 'success']);
    }

    // 13. Hapus Promo
    public function deletePromo($code)
    {
        Promo::where('code', $code)->delete();
        return response()->json(['status' => 'success']);
    }

    // 14. Hapus Category
    public function deleteCategory($name)
    {
        $decodedName = urldecode($name);
        
        // Clean related products
        Product::where('category', $decodedName)->update([
            'category' => '',
            'category_id' => null
        ]);
        
        Category::where('name', $decodedName)->delete();
        return response()->json(['status' => 'success']);
    }

    // 15. Pull Users
    public function pullUsers()
    {
        $users = User::all()->makeVisible(['passwordHash', 'salt']);
        return response()->json($users);
    }

    // 16. Pull Members
    public function pullMembers()
    {
        return response()->json(Member::all());
    }

    // 17. Pull Products — imagePath returned as RELATIVE path only
    // Mobile app will reconstruct the full URL using BASE_URL + 'storage/' + imagePath
    public function pullProducts()
    {
        $products = Product::all()->map(function ($product) {
            // Normalise: if imagePath is already a full URL, strip back to relative path
            if (!empty($product->imagePath) && str_starts_with($product->imagePath, 'http')) {
                // Extract everything after '/storage/'
                $pos = strpos($product->imagePath, '/storage/');
                if ($pos !== false) {
                    $product->imagePath = substr($product->imagePath, $pos + strlen('/storage/'));
                }
            }
            return $product;
        });

        return response()->json($products);
    }

    // 18. Pull Stock Movements
    public function pullStockMovements()
    {
        return response()->json(StockMovement::all());
    }

    // 19. Pull Sales
    public function pullSales()
    {
        return response()->json(Sale::with('items')->get());
    }

    // 20. Pull Settings
    public function pullSettings()
    {
        $setting = Setting::first();
        return response()->json($setting ? [$setting] : []);
    }

    // 21. Pull Audit Logs
    public function pullAuditLogs()
    {
        return response()->json(AuditLog::all());
    }

    // 22. Pull Promos
    public function pullPromos()
    {
        return response()->json(Promo::all());
    }

    // 23. Pull Categories
    public function pullCategories()
    {
        $categories = Category::orderBy('name')->get()->map(function ($cat) {
            return [
                'id'                 => $cat->id,
                'name'               => $cat->name,
                'created_at_epoch_ms' => $cat->createdAtEpochMs,
                'createdAtEpochMs'   => $cat->createdAtEpochMs,
                'isSynced'           => true,
            ];
        });
        return response()->json($categories);
    }
}
