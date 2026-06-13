<?php

namespace App\Http\Controllers\Web\Owner;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Setting;
use App\Exports\OwnerSummaryExport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    /**
     * Epoch ms helpers.
     */
    private function todayStartMs(): int
    {
        return Carbon::today()->getTimestampMs();
    }

    private function todayEndMs(): int
    {
        return Carbon::tomorrow()->getTimestampMs();
    }

    /**
     * Executive dashboard.
     */
    public function index()
    {
        $todayStart = $this->todayStartMs();
        $todayEnd   = $this->todayEndMs();

        // Today's KPIs
        $todayRevenue = Sale::where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->sum('total');

        $todayTxCount = Sale::where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->count();

        // Yesterday comparison for trend
        $yesterdayStart = Carbon::yesterday()->getTimestampMs();
        $yesterdayRevenue = Sale::where('createdAtEpochMs', '>=', $yesterdayStart)
            ->where('createdAtEpochMs', '<', $todayStart)
            ->sum('total');

        $yesterdayTxCount = Sale::where('createdAtEpochMs', '>=', $yesterdayStart)
            ->where('createdAtEpochMs', '<', $todayStart)
            ->count();

        $lowStockCount = Product::whereColumn('stock', '<=', 'minimumStock')->count();

        // Latest 10 sales with cashier names
        $latestSales = Sale::with('cashier')
            ->orderByDesc('createdAtEpochMs')
            ->limit(10)
            ->get();

        // Settings for koperasi info
        $settings = Setting::first();

        return view('owner.dashboard', compact(
            'todayRevenue',
            'todayTxCount',
            'yesterdayRevenue',
            'yesterdayTxCount',
            'lowStockCount',
            'latestSales',
            'settings'
        ));
    }

    /**
     * Chart data via AJAX — 7-day sales trend + top 5 products today.
     */
    public function chartData()
    {
        // 7-day sales trend
        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $dayStart = Carbon::today()->subDays($i)->getTimestampMs();
            $dayEnd   = Carbon::today()->subDays($i - 1)->getTimestampMs();

            $total = Sale::where('createdAtEpochMs', '>=', $dayStart)
                ->where('createdAtEpochMs', '<', $dayEnd)
                ->sum('total');

            $salesTrend[] = [
                'date'  => Carbon::today()->subDays($i)->format('d M'),
                'total' => (int) $total,
            ];
        }

        // Top 5 products today (by quantity sold)
        $todayStart = $this->todayStartMs();
        $todayEnd   = $this->todayEndMs();

        $todaySaleIds = Sale::where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->pluck('id');

        $topProducts = SaleItem::selectRaw('productName, SUM(quantity) as totalQty')
            ->whereIn('saleId', $todaySaleIds)
            ->groupBy('productName')
            ->orderByDesc('totalQty')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'name'     => $item->productName,
                'quantity' => (int) $item->totalQty,
            ]);

        return response()->json([
            'salesTrend'  => $salesTrend,
            'topProducts' => $topProducts,
        ]);
    }

    /**
     * Export today's summary as PDF.
     */
    public function exportPdf()
    {
        $todayStart = $this->todayStartMs();
        $todayEnd   = $this->todayEndMs();

        $todayRevenue = Sale::where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->sum('total');

        $todayTxCount = Sale::where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->count();

        $lowStockCount = Product::whereColumn('stock', '<=', 'minimumStock')->count();

        $sales = Sale::with('cashier')
            ->where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        $settings = Setting::first();

        $pdf = Pdf::loadView('pdf.owner-summary', compact(
            'todayRevenue', 'todayTxCount', 'lowStockCount', 'sales', 'settings'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('ringkasan-harian-' . Carbon::today()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export today's sales as Excel.
     */
    public function exportExcel()
    {
        $todayStart = $this->todayStartMs();
        $todayEnd   = $this->todayEndMs();

        $sales = Sale::with('cashier')
            ->where('createdAtEpochMs', '>=', $todayStart)
            ->where('createdAtEpochMs', '<', $todayEnd)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        return Excel::download(
            new OwnerSummaryExport($sales),
            'penjualan-harian-' . Carbon::today()->format('Y-m-d') . '.xlsx'
        );
    }
}
