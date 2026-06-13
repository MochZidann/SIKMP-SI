<?php

namespace App\Http\Controllers\Web\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Carbon;

class InventoryHealthController extends Controller
{
    /**
     * Inventory health analysis.
     */
    public function index()
    {
        // Total asset value (stock * price)
        $totalAssetValue = Product::selectRaw('SUM(stock * price) as total')->value('total') ?? 0;

        // Total SKU count
        $totalSku = Product::count();

        // Low stock
        $lowStockCount = Product::whereColumn('stock', '<=', 'minimumStock')->count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'minimumStock')
            ->orderBy('stock')
            ->get();

        // Dead stock — products with NO stock movements in last 30 days
        $thirtyDaysAgo = Carbon::now()->subDays(30)->getTimestampMs();

        $deadStockProducts = Product::whereDoesntHave('stockMovements', function ($q) use ($thirtyDaysAgo) {
            $q->where('createdAtEpochMs', '>=', $thirtyDaysAgo);
        })->where('stock', '>', 0)->get();

        $deadStockCount = $deadStockProducts->count();
        $deadStockValue = $deadStockProducts->sum(fn($p) => $p->stock * $p->price);

        // Asset by category
        $assetByCategory = Product::selectRaw('category, COUNT(*) as count, SUM(stock * price) as value')
            ->groupBy('category')
            ->orderByDesc('value')
            ->get();

        return view('owner.inventory-health', compact(
            'totalAssetValue',
            'totalSku',
            'lowStockCount',
            'lowStockProducts',
            'deadStockCount',
            'deadStockValue',
            'deadStockProducts',
            'assetByCategory'
        ));
    }
}
