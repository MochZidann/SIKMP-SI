<?php

namespace App\Http\Controllers\Web\Owner;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Setting;
use App\Exports\OwnerStockMutationExport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class StockReportController extends Controller
{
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
            default  => [Carbon::today()->getTimestampMs(), Carbon::tomorrow()->getTimestampMs()],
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

    private function buildQuery(Request $request, int $startMs, int $endMs)
    {
        $query = StockMovement::with(['product', 'user'])
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<', $endMs);

        if ($request->filled('type') && $request->get('type') !== 'ALL') {
            $query->where('type', $request->get('type'));
        }

        if ($request->filled('category')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category', $request->get('category'));
            });
        }

        return $query;
    }

    /**
     * Stock mutation report (read-only).
     */
    public function index(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $baseQuery = $this->buildQuery($request, $startMs, $endMs);

        // Summary metrics — use fresh queries from clone
        $totalIn = (clone $baseQuery)->where('quantityDelta', '>', 0)->sum('quantityDelta');
        $totalOut = abs((clone $baseQuery)->where('quantityDelta', '<', 0)->sum('quantityDelta'));
        $netDelta = $totalIn - $totalOut;

        // Paginated mutations
        $mutations = (clone $baseQuery)
            ->orderByDesc('createdAtEpochMs')
            ->paginate(20)
            ->appends($request->query());

        // Categories for filter dropdown
        $categories = Category::orderBy('name')->pluck('name');

        $filter      = $request->get('filter', 'today');
        $filterLabel = $this->filterLabel($request);

        return view('owner.stock-report', compact(
            'totalIn',
            'totalOut',
            'netDelta',
            'mutations',
            'categories',
            'filter',
            'filterLabel',
            'startMs',
            'endMs'
        ));
    }

    /**
     * Chart data — daily IN vs OUT grouped bar.
     */
    public function chartData(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $startDate = Carbon::createFromTimestampMs($startMs)->timezone('Asia/Jakarta')->startOfDay();
        $endDate   = Carbon::createFromTimestampMs($endMs)->timezone('Asia/Jakarta')->startOfDay();
        $days      = max($startDate->diffInDays($endDate), 1);

        $category = $request->get('category');
        $type = $request->get('type');

        $chartData = [];
        for ($i = 0; $i < $days; $i++) {
            $dayStart = $startDate->copy()->addDays($i)->getTimestampMs();
            $dayEnd   = $startDate->copy()->addDays($i + 1)->getTimestampMs();

            $dailyInQuery = StockMovement::where('createdAtEpochMs', '>=', $dayStart)
                ->where('createdAtEpochMs', '<', $dayEnd)
                ->where('quantityDelta', '>', 0);

            $dailyOutQuery = StockMovement::where('createdAtEpochMs', '>=', $dayStart)
                ->where('createdAtEpochMs', '<', $dayEnd)
                ->where('quantityDelta', '<', 0);

            if ($category) {
                $dailyInQuery->whereHas('product', function ($q) use ($category) {
                    $q->where('category', $category);
                });
                $dailyOutQuery->whereHas('product', function ($q) use ($category) {
                    $q->where('category', $category);
                });
            }

            if ($type && $type !== 'ALL') {
                $dailyInQuery->where('type', $type);
                $dailyOutQuery->where('type', $type);
            }

            $dailyIn = $dailyInQuery->sum('quantityDelta');
            $dailyOut = abs($dailyOutQuery->sum('quantityDelta'));

            $chartData[] = [
                'date'  => $startDate->copy()->addDays($i)->format('d M'),
                'in'    => (int) $dailyIn,
                'out'   => (int) $dailyOut,
            ];
        }

        return response()->json(['dailyMovements' => $chartData]);
    }

    /**
     * Export Excel.
     */
    public function exportExcel(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $mutations = $this->buildQuery($request, $startMs, $endMs)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        return Excel::download(
            new OwnerStockMutationExport($mutations),
            'laporan-stok-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export PDF.
     */
    public function exportPdf(Request $request)
    {
        [$startMs, $endMs] = $this->resolveRange($request);

        $baseQuery = $this->buildQuery($request, $startMs, $endMs);

        $totalIn  = (clone $baseQuery)->where('quantityDelta', '>', 0)->sum('quantityDelta');
        $totalOut = abs((clone $baseQuery)->where('quantityDelta', '<', 0)->sum('quantityDelta'));
        $netDelta = $totalIn - $totalOut;

        $mutations = (clone $baseQuery)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        $settings    = Setting::first();
        $filterLabel = $this->filterLabel($request);

        $pdf = Pdf::loadView('pdf.owner-stock-report', compact(
            'totalIn',
            'totalOut',
            'netDelta',
            'mutations',
            'settings',
            'filterLabel'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-stok-' . now()->format('Y-m-d') . '.pdf');
    }
}
