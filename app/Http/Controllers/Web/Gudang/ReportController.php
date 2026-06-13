<?php

namespace App\Http\Controllers\Web\Gudang;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Exports\StockMutationExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->input('range', '7d');
        $categoryFilter = $request->input('category');
        $typeFilter = $request->input('type', 'all');
        $customFrom = $request->input('from');
        $customTo = $request->input('to');

        // Calculate epoch ms range
        [$from, $to] = $this->resolveRange($range, $customFrom, $customTo);

        // Get distinct categories for filter dropdown
        $categories = Product::select('category')->distinct()->whereNotNull('category')->orderBy('category')->pluck('category');

        // Build mutation query
        $query = StockMovement::with('product', 'user')
            ->when($from, fn($q) => $q->where('createdAtEpochMs', '>=', $from))
            ->when($to, fn($q) => $q->where('createdAtEpochMs', '<=', $to))
            ->when($typeFilter === 'in', fn($q) => $q->where('quantityDelta', '>', 0))
            ->when($typeFilter === 'out', fn($q) => $q->where('quantityDelta', '<', 0))
            ->when($categoryFilter, function ($q) use ($categoryFilter) {
                $q->whereHas('product', fn($pq) => $pq->where('category', $categoryFilter));
            });

        // Summary metrics
        $cloneQuery = clone $query;
        $totalIn = (clone $cloneQuery)->where('quantityDelta', '>', 0)->sum('quantityDelta');
        $totalOut = abs((clone $cloneQuery)->where('quantityDelta', '<', 0)->sum('quantityDelta'));
        $netDelta = $totalIn - $totalOut;

        // Paginated mutations
        $mutations = $query->orderByDesc('createdAtEpochMs')->paginate(50)->appends($request->query());

        return view('gudang.reports', compact(
            'mutations',
            'totalIn',
            'totalOut',
            'netDelta',
            'range',
            'categoryFilter',
            'typeFilter',
            'categories',
            'customFrom',
            'customTo'
        ));
    }

    public function chartData(Request $request)
    {
        $range = $request->input('range', '7d');
        $categoryFilter = $request->input('category');
        $customFrom = $request->input('from');
        $customTo = $request->input('to');

        [$from, $to] = $this->resolveRange($range, $customFrom, $customTo);

        $movements = StockMovement::with('product')
            ->when($from, fn($q) => $q->where('createdAtEpochMs', '>=', $from))
            ->when($to, fn($q) => $q->where('createdAtEpochMs', '<=', $to))
            ->when($categoryFilter, function ($q) use ($categoryFilter) {
                $q->whereHas('product', fn($pq) => $pq->where('category', $categoryFilter));
            })
            ->orderBy('createdAtEpochMs')
            ->get();

        // Group by day
        $dailyData = [];
        foreach ($movements as $m) {
            $day = date('Y-m-d', $m->createdAtEpochMs / 1000);
            if (!isset($dailyData[$day])) {
                $dailyData[$day] = ['in' => 0, 'out' => 0];
            }
            if ($m->quantityDelta > 0) {
                $dailyData[$day]['in'] += $m->quantityDelta;
            } else {
                $dailyData[$day]['out'] += abs($m->quantityDelta);
            }
        }

        // Sort by date
        ksort($dailyData);

        $labels = array_keys($dailyData);
        $inData = array_values(array_map(fn($d) => $d['in'], $dailyData));
        $outData = array_values(array_map(fn($d) => $d['out'], $dailyData));

        return response()->json([
            'labels' => $labels,
            'in'     => $inData,
            'out'    => $outData,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $range = $request->input('range', '7d');
        $categoryFilter = $request->input('category');
        $typeFilter = $request->input('type', 'all');
        $customFrom = $request->input('from');
        $customTo = $request->input('to');

        [$from, $to] = $this->resolveRange($range, $customFrom, $customTo);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'stock_movement', null, 'Export laporan mutasi stok ke Excel');

        return Excel::download(
            new StockMutationExport($from, $to, $typeFilter, $categoryFilter),
            'mutasi_stok_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    /**
     * Resolve date range to epoch ms [from, to].
     */
    private function resolveRange(string $range, ?string $customFrom, ?string $customTo): array
    {
        $now = time();

        switch ($range) {
            case '7d':
                $from = ($now - 7 * 86400) * 1000;
                $to = $now * 1000;
                break;
            case '30d':
                $from = ($now - 30 * 86400) * 1000;
                $to = $now * 1000;
                break;
            case 'month':
                $from = strtotime(date('Y-m-01')) * 1000;
                $to = $now * 1000;
                break;
            case 'custom':
                $from = $customFrom ? strtotime($customFrom) * 1000 : null;
                $to = $customTo ? (strtotime($customTo) + 86400 - 1) * 1000 : null;
                break;
            default:
                $from = ($now - 7 * 86400) * 1000;
                $to = $now * 1000;
        }

        return [$from, $to];
    }
}
