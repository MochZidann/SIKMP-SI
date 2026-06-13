<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Helpers\PasswordHasher;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('auth_user')) {
            return $this->redirectToDashboard(session('auth_user')['role']);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !$user->isActive) {
            return back()->with('error', 'Username atau password salah.')->withInput();
        }

        if (!PasswordHasher::verify($request->password, $user->salt, $user->passwordHash)) {
            return back()->with([
                'error' => 'Username atau password salah.',
                'show_forgot_password' => true,
                'forgot_password_username' => $user->username,
            ])->withInput();
        }

        if ($user->needsPasswordReset) {
            return back()->with('error', 'Admin mewajibkan Anda ganti password. Hubungi admin.')->withInput();
        }

        // Store user in session (mirrors Android SessionManager)
        session([
            'auth_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
            ]
        ]);

        AuditLog::log($user->id, 'LOGIN', 'session', null, 'Web Dashboard Login');

        return $this->redirectToDashboard($user->role);
    }

    public function requestPasswordReset(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !$user->isActive) {
            $message = 'Username tidak ditemukan atau tidak aktif.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 404);
            }
            return redirect()->route('login')->with('error', $message);
        }

        $user->update(['needsPasswordReset' => true]);

        AuditLog::log($user->id, 'REQUEST_PASSWORD_RESET', 'user', $user->id, 'Permintaan reset password dari halaman login');

        $message = 'Permintaan reset password berhasil dikirimkan. Admin dapat mengelolanya di halaman pengguna.';
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 200);
        }
        return redirect()->route('login')->with('success', $message);
    }

    public function logout(Request $request)
    {
        $userId = session('auth_user.id');
        if ($userId) {
            AuditLog::log($userId, 'LOGOUT', 'session', null, 'Web Dashboard Logout');
        }

        $request->session()->forget('auth_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    private function redirectToDashboard(string $role)
    {
        return match ($role) {
            'ADMIN_SISTEM' => redirect()->route('admin.dashboard'),
            'ADMIN_GUDANG' => redirect()->route('gudang.dashboard'),
            'KASIR' => redirect()->route('kasir.dashboard'),
            'OWNER_PENGAWAS' => redirect()->route('owner.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
