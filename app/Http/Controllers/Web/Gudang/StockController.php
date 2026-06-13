<?php

namespace App\Http\Controllers\Web\Gudang;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter', 'all'); // all, low, ok

        $products = Product::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'low', fn($q) => $q->whereColumn('stock', '<=', 'minimumStock'))
            ->when($filter === 'ok', fn($q) => $q->whereColumn('stock', '>', 'minimumStock'))
            ->orderBy('name')
            ->paginate(20)
            ->appends($request->query());

        return view('gudang.stock.index', compact('products', 'search', 'filter'));
    }

    public function stockIn(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'note'     => 'nullable|string|max:500',
        ]);

        $authUser = session('auth_user');
        $qty = $validated['quantity'];

        DB::transaction(function () use ($product, $qty, $authUser, $validated) {
            $product->increment('stock', $qty);

            StockMovement::create([
                'productId'        => $product->id,
                'userId'           => $authUser['id'],
                'type'             => 'IN',
                'quantityDelta'    => $qty,
                'note'             => $validated['note'] ?? 'Stok masuk',
                'isSynced'         => false,
                'createdAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        });

        AuditLog::log(
            $authUser['id'],
            'STOCK_IN',
            'product',
            $product->id,
            "{$product->name}: +{$qty} (STOK_MASUK)"
        );

        return redirect()->route('gudang.stock')->with('success', "Stok masuk {$product->name}: +{$qty} unit.");
    }

    public function stockAdjust(Request $request, Product $product)
    {
        $validated = $request->validate([
            'new_stock' => 'required|integer|min:0',
            'note'      => 'nullable|string|max:500',
        ]);

        $authUser = session('auth_user');
        $oldStock = $product->stock;
        $newStock = $validated['new_stock'];
        $delta = $newStock - $oldStock;

        if ($delta === 0) {
            return redirect()->route('gudang.stock')->with('error', 'Stok baru sama dengan stok saat ini.');
        }

        DB::transaction(function () use ($product, $newStock, $delta, $authUser, $validated) {
            $product->update(['stock' => $newStock]);

            StockMovement::create([
                'productId'        => $product->id,
                'userId'           => $authUser['id'],
                'type'             => 'ADJUST',
                'quantityDelta'    => $delta,
                'note'             => $validated['note'] ?? 'Penyesuaian stok',
                'isSynced'         => false,
                'createdAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        });

        $sign = $delta > 0 ? '+' : '';
        AuditLog::log(
            $authUser['id'],
            'STOCK_ADJUST',
            'product',
            $product->id,
            "{$product->name}: {$sign}{$delta} (PENYESUAIAN)"
        );

        return redirect()->route('gudang.stock')->with('success', "Stok {$product->name} disesuaikan: {$oldStock} → {$newStock} ({$sign}{$delta}).");
    }
}
