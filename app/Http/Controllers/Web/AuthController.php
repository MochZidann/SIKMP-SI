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
            return back()->with('error', 'Username atau password salah.')->withInput();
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
