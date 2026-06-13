<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Exports\AuditLogExport;
use App\Models\AuditLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $period = $request->input('period', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        [$fromMs, $toMs] = $this->resolveDateRange($period, $dateFrom, $dateTo);

        $logs = AuditLog::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('action', 'like', "%{$search}%")
                       ->orWhere('entity', 'like', "%{$search}%")
                       ->orWhere('detail', 'like', "%{$search}%")
                       ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($fromMs, fn($q) => $q->where('createdAtEpochMs', '>=', $fromMs))
            ->when($toMs, fn($q) => $q->where('createdAtEpochMs', '<=', $toMs))
            ->orderBy('createdAtEpochMs', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit-logs', compact('logs', 'search', 'period', 'dateFrom', 'dateTo'));
    }

    public function exportExcel(Request $request)
    {
        $search = $request->input('search');
        $period = $request->input('period', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        [$fromMs, $toMs] = $this->resolveDateRange($period, $dateFrom, $dateTo);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'audit_log', null, 'Export audit log ke Excel');

        return Excel::download(
            new AuditLogExport($search, $fromMs, $toMs),
            'audit-log-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $search = $request->input('search');
        $period = $request->input('period', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        [$fromMs, $toMs] = $this->resolveDateRange($period, $dateFrom, $dateTo);

        $logs = AuditLog::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('action', 'like', "%{$search}%")
                       ->orWhere('entity', 'like', "%{$search}%")
                       ->orWhere('detail', 'like', "%{$search}%");
                });
            })
            ->when($fromMs, fn($q) => $q->where('createdAtEpochMs', '>=', $fromMs))
            ->when($toMs, fn($q) => $q->where('createdAtEpochMs', '<=', $toMs))
            ->orderBy('createdAtEpochMs', 'desc')
            ->get();

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'audit_log', null, 'Export audit log ke PDF');

        $pdf = Pdf::loadView('pdf.audit-logs', compact('logs'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('audit-log-' . date('Y-m-d') . '.pdf');
    }

    private function resolveDateRange(string $period, ?string $dateFrom, ?string $dateTo): array
    {
        $fromMs = null;
        $toMs   = null;

        switch ($period) {
            case 'today':
                $fromMs = Carbon::today()->getTimestampMs();
                $toMs   = Carbon::now()->getTimestampMs();
                break;
            case '7d':
                $fromMs = Carbon::now()->subDays(7)->startOfDay()->getTimestampMs();
                $toMs   = Carbon::now()->getTimestampMs();
                break;
            case '30d':
                $fromMs = Carbon::now()->subDays(30)->startOfDay()->getTimestampMs();
                $toMs   = Carbon::now()->getTimestampMs();
                break;
            case 'month':
                $fromMs = Carbon::now()->startOfMonth()->getTimestampMs();
                $toMs   = Carbon::now()->getTimestampMs();
                break;
            case 'custom':
                if ($dateFrom) {
                    $fromMs = Carbon::parse($dateFrom)->startOfDay()->getTimestampMs();
                }
                if ($dateTo) {
                    $toMs = Carbon::parse($dateTo)->endOfDay()->getTimestampMs();
                }
                break;
        }

        return [$fromMs, $toMs];
    }
}
