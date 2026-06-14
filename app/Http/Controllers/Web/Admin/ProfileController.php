<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $setting = Setting::orderByDesc('updatedAtEpochMs')->first();

        if (! $setting) {
            $setting = Setting::create([
                'koperasiName'    => 'Koperasi Desa Jajar',
                'koperasiAddress' => '',
                'koperasiPhone'   => '',
                'taxPercent'      => 0,
                'discountPercent' => 0,
                'shuParameter'    => 0,
                'latitude'        => -7.2575,
                'longitude'       => 110.4262,
                'isSynced'        => false,
                'updatedAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        }

        $qrisExists = Storage::disk('public')->exists('qris_payment.jpg');
        $settingHistory = AuditLog::query()
            ->where('entity', 'setting')
            ->orderByDesc('createdAtEpochMs')
            ->limit(10)
            ->get();

        return view('admin.profile', compact('setting', 'qrisExists', 'settingHistory'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'koperasiName'    => 'required|string|max:255',
            'koperasiAddress' => 'nullable|string|max:500',
            'koperasiPhone'   => 'nullable|string|max:20',
            'taxPercent'      => 'required|numeric|min:0|max:100',
            'discountPercent' => 'required|numeric|min:0|max:100',
            'shuParameter'    => 'required|numeric|min:0',
            'latitude'        => 'required|numeric|between:-90,90',
            'longitude'       => 'required|numeric|between:-180,180',
        ]);

        $setting = Setting::orderByDesc('updatedAtEpochMs')->first();

        if (! $setting) {
            $setting = Setting::create([
                'koperasiName'    => $request->koperasiName,
                'koperasiAddress' => $request->koperasiAddress,
                'koperasiPhone'   => $request->koperasiPhone ?? '',
                'taxPercent'      => $request->taxPercent,
                'discountPercent' => $request->discountPercent,
                'shuParameter'    => $request->shuParameter,
                'latitude'        => $request->latitude,
                'longitude'       => $request->longitude,
                'isSynced'        => false,
                'updatedAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        } else {
            $setting->update([
                'koperasiName'    => $request->koperasiName,
                'koperasiAddress' => $request->koperasiAddress,
                'koperasiPhone'   => $request->koperasiPhone ?? '',
                'taxPercent'      => $request->taxPercent,
                'discountPercent' => $request->discountPercent,
                'shuParameter'    => $request->shuParameter,
                'latitude'        => $request->latitude,
                'longitude'       => $request->longitude,
                'isSynced'        => false,
                'updatedAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        }

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'UPDATE', 'setting', $setting->id, 'Memperbarui profil koperasi');

        return redirect()->route('admin.profile')->with('success', 'Profil koperasi berhasil diperbarui.');
    }

    public function uploadQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Store as qris_payment.jpg in public disk
        $request->file('qris_image')->storeAs('', 'qris_payment.jpg', 'public');

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'UPLOAD', 'setting', 1, 'Upload gambar QRIS');

        return redirect()->route('admin.profile')->with('success', 'Gambar QRIS berhasil diupload.');
    }

    public function deleteQris()
    {
        if (Storage::disk('public')->exists('qris_payment.jpg')) {
            Storage::disk('public')->delete('qris_payment.jpg');
        }

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'DELETE', 'setting', 1, 'Menghapus gambar QRIS');

        return redirect()->route('admin.profile')->with('success', 'Gambar QRIS berhasil dihapus.');
    }
}
