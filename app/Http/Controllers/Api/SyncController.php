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

class SyncController extends Controller
{
    // 1. Sinkronisasi Users
    public function syncUsers(Request $request) {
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
            $user->username = $data['username'] ?? '';
            $user->name = $data['name'] ?? '';
            $user->passwordHash = $data['passwordHash'] ?? '';
            $user->salt = $data['salt'] ?? '';
            $user->role = $data['role'] ?? 'cashier';
            $user->isActive = $data['isActive'] ?? 1;
            $user->needsPasswordReset = $data['needsPasswordReset'] ?? 0;
            $user->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
            $user->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 2. Sinkronisasi Members
    public function syncMembers(Request $request) {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $member = null;
            if ($id) {
                $member = Member::find($id);
            }
            if (!$member && isset($data['memberNo'])) {
                $member = Member::where('memberNo', $data['memberNo'])->first();
            }
            if (!$member) {
                $member = new Member();
            }

            if ($id) $member->id = $id;
            $member->memberNo = $data['memberNo'] ?? '';
            $member->name = $data['name'] ?? '';
            $member->phone = $data['phone'] ?? null;
            $member->address = $data['address'] ?? null;
            $member->isActive = $data['isActive'] ?? 1;
            $member->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
            $member->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 3. Sinkronisasi Products
    public function syncProducts(Request $request) {
        $dataList = $request->json()->all();
        foreach ($dataList as $data) {
            $id = $data['id'] ?? null;
            $barcode = $data['barcode'] ?? null;
            $name = $data['name'] ?? '';
            
            $product = null;
            if ($id) {
                $product = Product::find($id);
            }
            if (!$product && !empty($barcode)) {
                $product = Product::where('barcode', $barcode)->first();
            }
            if (!$product && !empty($name)) {
                $product = Product::where('name', $name)->first();
            }
            if (!$product) {
                $product = new Product();
            }

            if ($id) $product->id = $id;
            $product->barcode = $barcode;
            $product->name = $name;
            $product->category = $data['category'] ?? '';
            $product->price = $data['price'] ?? 0;
            $product->stock = $data['stock'] ?? 0;
            $product->minimumStock = $data['minimumStock'] ?? 0;
            $product->expiredDateEpochMs = $data['expiredDateEpochMs'] ?? null;
            
            if (!empty($data['imageBase64'])) {
                try {
                    $imageDecoded = base64_decode($data['imageBase64']);
                    if ($imageDecoded !== false) {
                        $fileName = 'products/' . uniqid() . '_' . time() . '.jpg';
                        \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $imageDecoded);
                        
                        // Delete old product image if exists
                        if ($product->imagePath) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->imagePath);
                        }
                        
                        $product->imagePath = $fileName;
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to decode sync image: " . $e->getMessage());
                }
            } else {
                $clientImagePath = $data['imagePath'] ?? null;
                if ($clientImagePath && !str_starts_with($clientImagePath, '/')) {
                    $product->imagePath = $clientImagePath;
                }
            }

            $product->purchasePrice = $data['purchasePrice'] ?? 0;
            $product->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
            $product->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 4. Sinkronisasi Stock Movements
    public function syncStockMovements(Request $request) {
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
            $movement->productId = $data['productId'] ?? 0;
            $movement->userId = $data['userId'] ?? null;
            $movement->type = $data['type'] ?? '';
            $movement->quantityDelta = $data['quantityDelta'] ?? 0;
            $movement->note = $data['note'] ?? null;
            $movement->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
            $movement->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 5. Sinkronisasi Sales & Items (Penjualan)
    public function syncSales(Request $request) {
        $dataList = $request->json()->all();
        DB::beginTransaction();
        try {
            foreach ($dataList as $data) {
                $id = $data['id'] ?? null;
                $sale = null;
                if ($id) {
                    $sale = Sale::find($id);
                }
                if (!$sale && isset($data['transactionId'])) {
                    $sale = Sale::where('transactionId', $data['transactionId'])->first();
                }
                if (!$sale) {
                    $sale = new Sale();
                }

                if ($id) $sale->id = $id;
                $sale->transactionId = $data['transactionId'] ?? '';
                $sale->cashierId = $data['cashierId'] ?? null;
                $sale->subtotal = $data['subtotal'] ?? 0;
                $sale->discount = $data['discount'] ?? 0;
                $sale->tax = $data['tax'] ?? 0;
                $sale->total = $data['total'] ?? 0;
                $sale->paymentMethod = $data['paymentMethod'] ?? 'TUNAI';
                $sale->status = $data['status'] ?? 'SUCCESS';
                $sale->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
                $sale->save();

                if (isset($data['items'])) {
                    $sale->items()->delete(); // Hindari duplikat item
                    foreach ($data['items'] as $item) {
                        $saleItem = new SaleItem();
                        if (isset($item['id'])) {
                            $saleItem->id = $item['id'];
                        }
                        $saleItem->saleId = $sale->id;
                        $saleItem->productId = $item['productId'] ?? null;
                        $saleItem->productName = $item['productName'] ?? '';
                        $saleItem->unitPrice = $item['unitPrice'] ?? 0;
                        $saleItem->quantity = $item['quantity'] ?? 0;
                        $saleItem->lineTotal = $item['lineTotal'] ?? 0;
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
    public function syncSettings(Request $request) {
        $data = $request->json()->all();
        if (empty($data)) {
            return response()->json(['status' => 'success']);
        }
        Setting::updateOrCreate(
            ['id' => 1], // Selalu id 1
            [
                'koperasiName' => $data['koperasiName'] ?? '',
                'koperasiAddress' => $data['koperasiAddress'] ?? '',
                'koperasiPhone' => $data['koperasiPhone'] ?? '',
                'taxPercent' => $data['taxPercent'] ?? 0.0,
                'discountPercent' => $data['discountPercent'] ?? 0.0,
                'shuParameter' => $data['shuParameter'] ?? 0.0,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'updatedAtEpochMs' => $data['updatedAtEpochMs'] ?? null,
            ]
        );
        return response()->json(['status' => 'success']);
    }

    // 7. Sinkronisasi Audit Logs
    public function syncAuditLogs(Request $request) {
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
            $log->userId = $data['userId'] ?? null;
            $log->action = $data['action'] ?? '';
            $log->entity = $data['entity'] ?? '';
            $log->entityId = $data['entityId'] ?? null;
            $log->detail = $data['detail'] ?? null;
            $log->createdAtEpochMs = $data['createdAtEpochMs'] ?? null;
            $log->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 8. Sinkronisasi Promos
    public function syncPromos(Request $request) {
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
            $promo->code = $data['code'] ?? '';
            $promo->name = $data['name'] ?? '';
            $promo->description = $data['description'] ?? null;
            $promo->discountPercent = $data['discountPercent'] ?? 0.0;
            $promo->validUntilEpochMs = $data['validUntilEpochMs'] ?? 0;
            $promo->isActive = $data['isActive'] ?? 1;
            $promo->save();
        }
        return response()->json(['status' => 'success']);
    }

    // 9. Sinkronisasi Categories
    public function syncCategories(Request $request) {
        return response()->json(['status' => 'success']);
    }

    // 10. Hapus User
    public function deleteUser($username) {
        User::where('username', $username)->delete();
        return response()->json(['status' => 'success']);
    }

    // 11. Hapus Member
    public function deleteMember($memberNo) {
        Member::where('memberNo', $memberNo)->delete();
        return response()->json(['status' => 'success']);
    }

    // 12. Hapus Product
    public function deleteProduct($barcodeOrName) {
        Product::where('barcode', $barcodeOrName)
            ->orWhere('name', $barcodeOrName)
            ->delete();
        return response()->json(['status' => 'success']);
    }

    // 13. Hapus Promo
    public function deletePromo($code) {
        Promo::where('code', $code)->delete();
        return response()->json(['status' => 'success']);
    }

    // 14. Hapus Category (Dummy since categories table is purely local/firestore)
    public function deleteCategory($name) {
        return response()->json(['status' => 'success']);
    }

    // 15. Pull Users
    public function pullUsers() {
        $users = User::all()->makeVisible(['passwordHash', 'salt']);
        return response()->json($users);
    }

    // 16. Pull Members
    public function pullMembers() {
        return response()->json(Member::all());
    }

    // 17. Pull Products
    public function pullProducts() {
        return response()->json(Product::all());
    }

    // 18. Pull Stock Movements
    public function pullStockMovements() {
        return response()->json(StockMovement::all());
    }

    // 19. Pull Sales
    public function pullSales() {
        return response()->json(Sale::with('items')->get());
    }

    // 20. Pull Settings
    public function pullSettings() {
        $setting = Setting::first();
        return response()->json($setting ? [$setting] : []);
    }

    // 21. Pull Audit Logs
    public function pullAuditLogs() {
        return response()->json(AuditLog::all());
    }

    // 22. Pull Promos
    public function pullPromos() {
        return response()->json(Promo::all());
    }
}
