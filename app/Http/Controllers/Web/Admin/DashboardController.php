<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Member;
use App\Models\Promo;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers   = User::query()->count('*');
        $totalMembers = Member::query()->count('*');
        $activePromos = Promo::query()->where('isActive', true)
            ->where('validUntilEpochMs', '>=', now()->timestamp * 1000)
            ->count();

        $recentLogs = AuditLog::query()->with('user')
            ->orderBy('createdAtEpochMs', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalMembers',
            'activePromos',
            'recentLogs'
        ));
    }
}