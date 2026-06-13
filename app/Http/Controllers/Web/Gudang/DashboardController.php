<?php

namespace App\Http\Controllers\Web\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary metrics
        $totalSku = Product::count();
        $totalStock = Product::sum('stock');
        $categoryCount = Product::distinct('category')->count('category');
        $lowStockCount = Product::whereColumn('stock', '<=', 'minimumStock')->count();

        // Restock alerts: products where stock <= minimumStock, ordered by deficit severity
        $restockAlerts = Product::whereColumn('stock', '<=', 'minimumStock')
            ->selectRaw('*, (minimumStock - stock) as deficit')
            ->orderByDesc('deficit')
            ->limit(20)
            ->get();

        // Latest 10 stock movements with product info
        $latestMovements = StockMovement::with('product', 'user')
            ->orderByDesc('createdAtEpochMs')
            ->limit(10)
            ->get();

        return view('gudang.dashboard', compact(
            'totalSku',
            'totalStock',
            'categoryCount',
            'lowStockCount',
            'restockAlerts',
            'latestMovements'
        ));
    }
}
