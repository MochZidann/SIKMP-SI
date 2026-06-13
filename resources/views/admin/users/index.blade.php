@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')

@section('content')
<div x-data="{
    showCreate: false,
    showEdit: false,
    showDelete: false,
    showReset: false,
    editUser: { id: '', name: '', username: '', role: '', isActive: true },
    deleteUser: { id: '', name: '' },
    resetUser: { id: '', name: '' },
    async openEdit(id) {
        const res = await fetch(`/admin/users/${id}/edit`);
        this.editUser = await res.json();
        this.editUser.isActive = !!this.editUser.isActive;
        this.showEdit = true;
    },
    openDelete(id, name) { this.deleteUser = { id, name }; this.showDelete = true; },
    openReset(id, name) { this.resetUser = { id, name }; this.showReset = true; }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Daftar Pengguna</h3>
            <p class="text-sm text-gray-500">Kelola semua akun pengguna sistem</p>
        </div>
        <button @click="showCreate = true" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-red-200 transition hover:bg-red-700 hover:shadow-md active:scale-[0.98]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah User
        </button>
    </div>

    {{-- Search & Filter --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau username..."
                    class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
            </div>
            <select name="role" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                <option value="">Semua Role</option>
                <option value="ADMIN_SISTEM" {{ $role === 'ADMIN_SISTEM' ? 'selected' : '' }}>Admin Sistem</option>
                <option value="ADMIN_GUDANG" {{ $role === 'ADMIN_GUDANG' ? 'selected' : '' }}>Admin Gudang</option>
                <option value="KASIR" {{ $role === 'KASIR' ? 'selected' : '' }}>Kasir</option>
                <option value="OWNER_PENGAWAS" {{ $role === 'OWNER_PENGAWAS' ? 'selected' : '' }}>Owner/Pengawas</option>
            </select>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gray-100 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-200 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter
            </button>
            @if($search || $role)
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 rounded-xl bg-gray-50 px-4 py-2.5 text-sm text-gray-500 hover:bg-gray-100 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Navigation Tabs --}}
    <div class="flex border-b border-gray-200">
        <a href="{{ route('admin.users.index', array_merge(request()->except(['page', 'tab']), ['tab' => 'all'])) }}"
           class="pb-3 px-4 text-sm font-semibold border-b-2 transition-all {{ $tab !== 'reset_requests' ? 'border-red-600 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            Semua Pengguna
        </a>
        <a href="{{ route('admin.users.index', array_merge(request()->except(['page', 'tab']), ['tab' => 'reset_requests'])) }}"
           class="pb-3 px-4 text-sm font-semibold border-b-2 transition-all flex items-center gap-2 {{ $tab === 'reset_requests' ? 'border-red-600 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            Permintaan Reset
            @if($resetRequestsCount > 0)
                <span class="inline-flex items-center justify-center h-5 px-2 text-xs font-bold leading-none text-white bg-red-600 rounded-full animate-pulse">
                    {{ $resetRequestsCount }}
                </span>
            @endif
        </a>
    </div>

    {{-- Users Table --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">User</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Username</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Role</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Dibuat</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full flex items-center justify-center text-sm font-bold text-white
                                    @if($user->role === 'ADMIN_SISTEM') bg-red-500
                                    @elseif($user->role === 'ADMIN_GUDANG') bg-purple-500
                                    @elseif($user->role === 'KASIR') bg-blue-500
                                    @else bg-emerald-500
                                    @endif
                                ">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                    @if($user->id === session('auth_user.id'))
                                        <span class="text-xs text-red-500 font-medium">← Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-mono">{{ $user->username }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                                @if($user->role === 'ADMIN_SISTEM') bg-red-50 text-red-700
                                @elseif($user->role === 'ADMIN_GUDANG') bg-purple-50 text-purple-700
                                @elseif($user->role === 'KASIR') bg-blue-50 text-blue-700
                                @else bg-emerald-50 text-emerald-700
                                @endif
                            ">
                                @if($user->role === 'ADMIN_SISTEM') Admin Sistem
                                @elseif($user->role === 'ADMIN_GUDANG') Admin Gudang
                                @elseif($user->role === 'KASIR') Kasir
                                @else Owner/Pengawas
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->needsPasswordReset)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 animate-pulse border border-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Butuh Reset Password
                            </span>
                            @else
                            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition
                                    {{ $user->isActive ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}"
                                    {{ $user->id === session('auth_user.id') ? 'disabled' : '' }}>
                                    <span class="h-1.5 w-1.5 rounded-full {{ $user->isActive ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                    {{ $user->isActive ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::createFromTimestampMs($user->createdAtEpochMs)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-1">
                                <button @click="openEdit({{ $user->id }})" class="rounded-lg p-2 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition" title="Edit">
                                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="openReset({{ $user->id }}, '{{ addslashes($user->name) }}')" 
                                        class="rounded-lg p-2 transition {{ $user->needsPasswordReset ? 'text-amber-600 bg-amber-50 hover:bg-amber-100 animate-pulse ring-2 ring-amber-300' : 'text-gray-400 hover:bg-amber-50 hover:text-amber-600' }}" 
                                        title="Reset Password">
                                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </button>
                                @if($user->id !== session('auth_user.id'))
                                <button @click="openDelete({{ $user->id }}, '{{ addslashes($user->name) }}')" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 transition" title="Hapus">
                                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <p class="mt-3 text-sm font-medium text-gray-500">Tidak ada user ditemukan.</p>
                            <button @click="showCreate = true" class="mt-3 text-sm font-medium text-red-600 hover:text-red-700 transition">+ Tambah User Baru</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="border-t border-gray-100 px-6 py-4">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    {{-- CREATE MODAL --}}
    <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showCreate = false"></div>
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tambah User Baru</h3>
                    <p class="text-sm text-gray-500">Isi form di bawah untuk membuat akun baru</p>
                </div>
                <div class="space-y-4 px-6 py-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition" placeholder="Masukkan nama lengkap">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition" placeholder="Username untuk login">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required minlength="6" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition" placeholder="Minimal 6 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                        <select name="role" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                            <option value="">Pilih Role</option>
                            <option value="ADMIN_SISTEM">Admin Sistem</option>
                            <option value="ADMIN_GUDANG">Admin Gudang</option>
                            <option value="KASIR">Kasir</option>
                            <option value="OWNER_PENGAWAS">Owner/Pengawas</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="isActive" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-red-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                        </label>
                        <span class="text-sm font-medium text-gray-700">Aktifkan Akun</span>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                    <button type="button" @click="showCreate = false" class="rounded-xl px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Batal</button>
                    <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition active:scale-[0.98]">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showEdit = false"></div>
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <form method="POST" :action="`/admin/users/${editUser.id}`">
                @csrf
                @method('PUT')
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Edit User</h3>
                    <p class="text-sm text-gray-500">Perbarui informasi user</p>
                </div>
                <div class="space-y-4 px-6 py-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="editUser.name" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" x-model="editUser.username" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-gray-400">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" minlength="6" class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition" placeholder="••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                        <select name="role" x-model="editUser.role" required class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                            <option value="ADMIN_SISTEM">Admin Sistem</option>
                            <option value="ADMIN_GUDANG">Admin Gudang</option>
                            <option value="KASIR">Kasir</option>
                            <option value="OWNER_PENGAWAS">Owner/Pengawas</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="isActive" value="1" :checked="editUser.isActive" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-red-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                        </label>
                        <span class="text-sm font-medium text-gray-700">Akun Aktif</span>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4">
                    <button type="button" @click="showEdit = false" class="rounded-xl px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Batal</button>
                    <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition active:scale-[0.98]">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showDelete = false"></div>
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl p-6 text-center" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50">
                <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">Hapus User</h3>
            <p class="mt-2 text-sm text-gray-500">Yakin ingin menghapus <strong x-text="deleteUser.name" class="text-gray-900"></strong>? Tindakan ini tidak bisa dikembalikan.</p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <button @click="showDelete = false" class="rounded-xl px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Batal</button>
                <form method="POST" :action="`/admin/users/${deleteUser.id}`">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    {{-- RESET PASSWORD MODAL --}}
    <div x-show="showReset" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showReset = false"></div>
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl p-6 text-center" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-50 animate-pulse">
                <svg class="h-7 w-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">Persetujuan Reset Password</h3>
            <p class="mt-2 text-sm text-gray-500">Apakah Anda ingin menyetujui permintaan reset password untuk <strong x-text="resetUser.name" class="text-gray-900"></strong>? Password akan diatur ulang ke default: <code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs font-mono font-bold text-amber-700">123456</code></p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <button @click="showReset = false" class="rounded-xl px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Batal</button>
                <form method="POST" :action="`/admin/users/${resetUser.id}/reset-password`">
                    @csrf
                    <button type="submit" class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600 transition">Ya, Setujui & Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
@push('scripts')
<script>
    document.addEventListener('alpine:init', () => { /* errors present, modals will show via server-side redirect */ });
</script>
@endpush
@endif
@endsection
