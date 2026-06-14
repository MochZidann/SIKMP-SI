<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $authUser  = session('auth_user');
        $dateFrom  = $request->get('date_from', Carbon::today()->format('Y-m-d'));
        $dateTo    = $request->get('date_to', Carbon::today()->format('Y-m-d'));

        $startMs = (int)(Carbon::parse($dateFrom)->startOfDay()->timestamp * 1000);
        $endMs   = (int)(Carbon::parse($dateTo)->endOfDay()->timestamp * 1000);

        $query = Sale::query()->where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<=', $endMs);

        // Summary stats
        $totalRevenue      = (clone $query)->sum('total');
        $totalTransactions = (clone $query)->count();
        $totalDiscount     = (clone $query)->sum('discount');
        $totalTax          = (clone $query)->sum('tax');
        $totalSubtotal     = (clone $query)->sum('subtotal');
        $labaKotor         = max(0, $totalSubtotal - $totalDiscount);
        $avgTransaction    = $totalTransactions > 0 ? (int)($totalRevenue / $totalTransactions) : 0;

        // Paginated list
        $sales = (clone $query)->orderByDesc('createdAtEpochMs')->paginate(15);
        $sales->appends($request->only('date_from', 'date_to'));

        return view('kasir.reports', compact(
            'sales',
            'totalRevenue',
            'totalTransactions',
            'totalDiscount',
            'totalTax',
            'labaKotor',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * JSON data for ApexCharts bar chart (daily revenue for current period).
     */
    public function chartData(Request $request)
    {
        $authUser  = session('auth_user');
        $dateFrom  = $request->get('date_from', Carbon::today()->subDays(6)->format('Y-m-d'));
        $dateTo    = $request->get('date_to', Carbon::today()->format('Y-m-d'));

        $startMs = (int)(Carbon::parse($dateFrom)->startOfDay()->timestamp * 1000);
        $endMs   = (int)(Carbon::parse($dateTo)->endOfDay()->timestamp * 1000);

        $salesByDate = Sale::query()->where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<=', $endMs)
            ->selectRaw("DATE_FORMAT(FROM_UNIXTIME(createdAtEpochMs / 1000), '%d %b') as date")
            ->selectRaw('SUM(total) as revenue')
            ->groupBy(DB::raw("DATE(FROM_UNIXTIME(createdAtEpochMs / 1000))"))
            ->orderBy(DB::raw("DATE(FROM_UNIXTIME(createdAtEpochMs / 1000))"))
            ->pluck('revenue', 'date')
            ->toArray();

        $dailyData = [];
        $current   = Carbon::parse($dateFrom);
        $end       = Carbon::parse($dateTo);

        while ($current->lte($end)) {
            $label = $current->format('d M');

            $dailyData[] = [
                'date'    => $label,
                'revenue' => (int) ($salesByDate[$label] ?? 0),
            ];

            $current->addDay();
        }

        return response()->json($dailyData);
    }

    /**
     * Export sales report PDF.
     */
    public function exportPdf(Request $request)
    {
        $authUser  = session('auth_user');
        $dateFrom  = $request->get('date_from', Carbon::today()->format('Y-m-d'));
        $dateTo    = $request->get('date_to', Carbon::today()->format('Y-m-d'));

        $startMs = (int)(Carbon::parse($dateFrom)->startOfDay()->timestamp * 1000);
        $endMs   = (int)(Carbon::parse($dateTo)->endOfDay()->timestamp * 1000);

        $sales = Sale::query()->where('cashierId', $authUser['id'])
            ->where('status', 'SUCCESS')
            ->where('createdAtEpochMs', '>=', $startMs)
            ->where('createdAtEpochMs', '<=', $endMs)
            ->orderByDesc('createdAtEpochMs')
            ->get();

        $totalRevenue      = $sales->sum('total');
        $totalTransactions = $sales->count();
        $totalDiscount     = $sales->sum('discount');
        $totalTax          = $sales->sum('tax');
        $totalSubtotal     = $sales->sum('subtotal');
        $labaKotor         = max(0, $totalSubtotal - $totalDiscount);

        $settings = Setting::query()->first();

        $pdf = Pdf::loadView('pdf.sales-report', compact(
            'sales',
            'totalRevenue',
            'totalTransactions',
            'totalDiscount',
            'totalTax',
            'labaKotor',
            'dateFrom',
            'dateTo',
            'authUser',
            'settings'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("laporan-penjualan-{$dateFrom}-{$dateTo}.pdf");
    }

    /**
     * Generate receipt PDF for a single transaction.
     */
    public function receiptPdf($sale)
    {
        $sale     = Sale::query()->with('items', 'cashier')->findOrFail($sale);
        $settings = Setting::query()->first();

        $pdf = Pdf::loadView('pdf.receipt', compact('sale', 'settings'));

        // Thermal receipt: 80mm width ~ 226pt
        $pdf->setPaper([0, 0, 226, 800], 'portrait');

        return $pdf->download("struk-{$sale->transactionId}.pdf");
    }
}