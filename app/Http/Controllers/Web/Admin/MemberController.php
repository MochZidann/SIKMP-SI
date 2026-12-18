<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Exports\MemberExport;
use App\Models\AuditLog;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $members = Member::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('memberNo', 'like', "%{$search}%")
                       ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status !== null && $status !== '', function ($q) use ($status) {
                $q->where('isActive', $status === 'active');
            })
            ->orderBy('createdAtEpochMs', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search', 'status'));
    }

    public function create()
    {
        return redirect()->route('admin.members.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $memberNo = $this->generateMemberNo();

        $member = Member::create([
            'memberNo'         => $memberNo,
            'name'             => $request->name,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'isActive'         => true,
            'isSynced'         => false,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'CREATE', 'member', $member->id, "Membuat anggota: {$member->name} ({$memberNo})");

        return redirect()->route('admin.members.index')->with('success', "Anggota \"{$member->name}\" berhasil ditambahkan dengan No. {$memberNo}.");
    }

    public function edit(Member $member)
    {
        return response()->json($member);
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $member->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'UPDATE', 'member', $member->id, "Memperbarui anggota: {$member->name}");

        return redirect()->route('admin.members.index')->with('success', "Anggota \"{$member->name}\" berhasil diperbarui.");
    }

    public function destroy(Member $member)
    {
        $memberName = $member->name;
        $member->delete();

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'DELETE', 'member', $member->id, "Menghapus anggota: {$memberName}");

        return redirect()->route('admin.members.index')->with('success', "Anggota \"{$memberName}\" berhasil dihapus.");
    }

    public function toggleActive(Member $member)
    {
        $member->update(['isActive' => !$member->isActive]);

        $status   = $member->isActive ? 'diaktifkan' : 'dinonaktifkan';
        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'TOGGLE_ACTIVE', 'member', $member->id, "Anggota {$member->name} {$status}");

        return redirect()->route('admin.members.index')->with('success', "Anggota \"{$member->name}\" berhasil {$status}.");
    }

    public function exportExcel()
    {
        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'member', null, 'Export data anggota ke Excel');

        return Excel::download(new MemberExport, 'anggota-koperasi-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $members = Member::orderBy('memberNo')->get();

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'member', null, 'Export data anggota ke PDF');

        $pdf = Pdf::loadView('pdf.members', compact('members'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('anggota-koperasi-' . date('Y-m-d') . '.pdf');
    }

    private function generateMemberNo(): string
    {
        $last = Member::selectRaw("MAX(CAST(SUBSTRING(memberNo, 5) AS UNSIGNED)) as max_no")
            ->value('max_no');

        $nextNumber = ($last ?? 0) + 1;

        return 'MBR-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
