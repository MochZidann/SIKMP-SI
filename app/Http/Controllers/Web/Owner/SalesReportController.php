<?php

namespace App\Http\Controllers\Web\Owner;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Exports\OwnerSalesExport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesReportController extends Controller
{
    /**
     * Resolve start/end epoch ms from filter preset or custom dates.
     */
    private function resolveRange(Request $request): array
    {
        $filter = $request->get('filter', 'today');

        return match ($filter) {
            '7d'     => [Carbon::today()->subDays(6)->getTimestampMs(), Carbon::tomorrow()->getTimestampMs()],
            '30d'    => [Carbon::today()->subDays(29)->getTimestampMs(), Carbon::tomorrow()->getTimestampMs()],
            'month'  => [Carbon::now()->startOfMonth()->getTimestampMs(), Carbon::tomorrow()->getTimestampMs()],
            'custom' => [
                $request->filled('start') ? Carbon::parse($request->get('start'))->startOfDay()->getTimestampMs() : Carbon::today()->getTimestampMs(),
                $request->filled('end') ? Carbon::parse($request->get('end'))->endOfDay()->getTimestampMs() : Carbon::tomorrow()->getTimestampMs(),
            ],
            default  => [Carbon::today()->getTimestampMs(), Carbon::tomorrow()->getTimestampMs()], // today
        };
    }

    private function filterLabel(Request $request): string
    {
        return match ($request->get('filter', 'today')) {
            '7d'    => '7 Hari Terakhir',
            '30d'   => '30 Hari Terakhir',
            'month' => 'Bulan Ini',
            'custom' => ($request->get('start', '-') . ' s/d ' . $request->get('end', '-')),
            default => 'Hari Ini',
        };
    }

    /**
     * Advanced sales analytics view.
     */
    public function index(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        // KPIs
        $revenue = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->sum('total');

        $txCount = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->count();

        $saleIds = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->pluck('id');

        $itemsSold = SaleItem::whereIn('saleId', $saleIds)->sum('quantity');

        $avgBasket = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->avg('total') ?? 0;
        $avgBasket = (int) round($avgBasket);

        // Paginated sales
        $sales = Sale::with('cashier')
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->orderByDesc('createdAtEpochMs')
            ->paginate(20)
            ->appends($request->query());

        $filter      = $request->get('filter', 'today');
        $filterLabel = $this->filterLabel($request);

        return view('owner.sales-report', compact(
            'revenue',
            'txCount',
            'itemsSold',
            'avgBasket',
            'sales',
            'filter',
            'filterLabel',
            'startMs',
            'endMs'
        ));
    }

    /**
     * Chart data JSON — revenue trend + top 5 products.
     */
    public function chartData(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        // Calculate number of days in range
        $startDate = Carbon::createFromTimestampMs($startMs)->timezone('Asia/Jakarta')->startOfDay();
        $endDate   = Carbon::createFromTimestampMs($endMs)->timezone('Asia/Jakarta')->startOfDay();
        $days      = $startDate->diffInDays($endDate);
        $days      = max($days, 1);

        // Daily revenue trend
        $trend = [];
        for ($i = 0; $i < $days; $i++) {
            $dayStart = $startDate->copy()->addDays($i)->getTimestampMs();
            $dayEnd   = $startDate->copy()->addDays($i + 1)->getTimestampMs();

            $total = Sale::where('createdAtEpochMs', '>=', $dayStart)
                ->where('createdAtEpochMs', '<', $dayEnd)
                ->sum('total');

            $trend[] = [
                'date'  => $startDate->copy()->addDays($i)->format('d M'),
                'total' => (int) $total,
            ];
        }

        // Top 5 products by quantity
        $saleIds = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->pluck('id');

        $topProducts = SaleItem::selectRaw('productName, SUM(quantity) as totalQty')
            ->whereIn('saleId', $saleIds)
            ->groupBy('productName')
            ->orderByDesc('totalQty')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'name'     => $item->productName,
                'quantity' => (int) $item->totalQty,
            ]);

        return response()->json([
            'revenueTrend' => $trend,
            'topProducts'  => $topProducts,
        ]);
    }

    /**
     * Export Excel.
     */
    public function exportExcel(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $sales = Sale::with(['cashier', 'items'])
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        $label = $this->filterLabel($request);

        return Excel::download(
            new OwnerSalesExport($sales),
            'laporan-penjualan-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export PDF.
     */
    public function exportPdf(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $revenue = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->sum('total');

        $txCount = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->count();

        $saleIds = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->pluck('id');

        $itemsSold = SaleItem::whereIn('saleId', $saleIds)->sum('quantity');
        $avgBasket = Sale::where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->avg('total') ?? 0;
        $avgBasket = (int) round($avgBasket);

        $sales = Sale::with('cashier')
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        $settings    = Setting::first();
        $filterLabel = $this->filterLabel($request);

        $pdf = Pdf::loadView('pdf.owner-sales-report', compact(
            'revenue',
            'txCount',
            'itemsSold',
            'avgBasket',
            'sales',
            'settings',
            'filterLabel'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-' . now()->format('Y-m-d') . '.pdf');
    }
}
