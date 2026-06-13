<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $authUser = session('auth_user');

        // Today's epoch boundaries
        $todayStart = (int)(Carbon::today()->timestamp * 1000);
        $todayEnd   = (int)(Carbon::tomorrow()->timestamp * 1000);

        // Today's sales by this cashier
        $todayRevenue = Sale::where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->sum('total');

        $todayTransactions = Sale::where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->count();

        $todayItems = Sale::where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->join('sale_items', 'sales.id', '=', 'sale_items.saleId')
            ->sum('sale_items.quantity');

        $avgTransaction = $todayTransactions > 0
            ? (int)($todayRevenue / $todayTransactions)
            : 0;

        // Recent transactions by this cashier
        $recentSales = Sale::where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->orderByDesc('createdAtEpochMs')
            ->limit(10)
            ->get();

        // Low stock alerts
        $lowStockCount = Product::whereColumn('stock', '<=', 'minimumStock')->count();

        return view('kasir.dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'todayItems',
            'avgTransaction',
            'recentSales',
            'lowStockCount'
        ));
    }
}
