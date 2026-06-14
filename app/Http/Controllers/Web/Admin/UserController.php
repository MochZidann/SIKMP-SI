<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\PasswordHasher;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role   = $request->input('role');
        $tab    = $request->input('tab', 'all');

        $users = User::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($role, fn($q) => $q->where('role', $role))
            ->when($tab === 'reset_requests', fn($q) => $q->where('needsPasswordReset', true))
            ->orderBy('createdAtEpochMs', 'desc')
            ->paginate(15)
            ->withQueryString();

        $resetRequestsCount = User::where('needsPasswordReset', true)->count();

        return view('admin.users.index', compact('users', 'search', 'role', 'tab', 'resetRequestsCount'));
    }

    public function create()
    {
        return view('admin.users.index'); // handled by modal
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:ADMIN_SISTEM,ADMIN_GUDANG,KASIR,OWNER_PENGAWAS',
        ]);

        $salt = PasswordHasher::generateSalt();
        $hash = PasswordHasher::hash($request->password, $salt);

        $user = User::create([
            'name'               => $request->name,
            'username'           => $request->username,
            'passwordHash'       => $hash,
            'salt'               => $salt,
            'role'               => $request->role,
            'isActive'           => $request->boolean('isActive', true),
            'needsPasswordReset' => false,
            'createdAtEpochMs'   => (int)(microtime(true) * 1000),
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'CREATE', 'user', $user->id, "Membuat user: {$user->name} ({$user->role})");

        \App\Services\FirebaseService::syncUser($user);

        return redirect()->route('admin.users.index')->with('success', "User \"{$user->name}\" berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:ADMIN_SISTEM,ADMIN_GUDANG,KASIR,OWNER_PENGAWAS',
        ]);

        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'role'     => $request->role,
            'isActive' => $request->boolean('isActive', true),
        ];

        if ($request->filled('password')) {
            $salt = PasswordHasher::generateSalt();
            $data['passwordHash'] = PasswordHasher::hash($request->password, $salt);
            $data['salt']         = $salt;
            $data['needsPasswordReset'] = false;
        }

        $user->update($data);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'UPDATE', 'user', $user->id, "Memperbarui user: {$user->name}");

        \App\Services\FirebaseService::syncUser($user);

        return redirect()->route('admin.users.index')->with('success', "User \"{$user->name}\" berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        $authUser = session('auth_user');

        if ($user->id === $authUser['id']) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $userName = $user->name;
        $username = $user->username;
        $user->delete();

        AuditLog::log($authUser['id'], 'DELETE', 'user', $user->id, "Menghapus user: {$userName}");

        \App\Services\FirebaseService::deleteUser($username);

        return redirect()->route('admin.users.index')->with('success', "User \"{$userName}\" berhasil dihapus.");
    }

    public function resetPassword(User $user)
    {
        $salt = PasswordHasher::generateSalt();
        $hash = PasswordHasher::hash('123456', $salt);

        $user->update([
            'passwordHash'       => $hash,
            'salt'               => $salt,
            'needsPasswordReset' => false,
            'isSynced'           => false,
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'RESET_PASSWORD', 'user', $user->id, "Reset password user: {$user->name}");

        \App\Services\FirebaseService::syncUser($user);

        return redirect()->back(fallback: route('admin.users.index'))->with('success', "Password \"{$user->name}\" berhasil direset ke '123456'.");
    }

    public function toggleActive(User $user)
    {
        $authUser = session('auth_user');

        if ($user->id === $authUser['id']) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['isActive' => !$user->isActive]);

        $status = $user->isActive ? 'diaktifkan' : 'dinonaktifkan';
        AuditLog::log($authUser['id'], 'TOGGLE_ACTIVE', 'user', $user->id, "User {$user->name} {$status}");

        \App\Services\FirebaseService::syncUser($user);

        return redirect()->route('admin.users.index')->with('success', "User \"{$user->name}\" berhasil {$status}.");
    }
}
