{{-- Admin Sistem Navigation (Ramah Orang Awam & Orang Tua) --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-1.5 text-xs font-bold uppercase tracking-wider text-gray-500">Menu Utama</p>

<a href="{{ route('admin.dashboard') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.dashboard') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.dashboard') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Beranda Admin</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.dashboard') ? 'text-red-600' : 'text-gray-500' }} truncate">Ringkasan sistem koperasi</p>
    </div>
</a>

<p class="px-3 mt-3.5 mb-1.5 text-xs font-bold uppercase tracking-wider text-gray-500">Pengguna & Anggota</p>

<a href="{{ route('admin.users.index') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.users') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.users') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Kelola Akun Staf</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.users') ? 'text-red-600' : 'text-gray-500' }} truncate">Akun kasir, gudang & pemilik</p>
    </div>
</a>

<a href="{{ route('admin.members.index') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.members') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.members') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Daftar Anggota</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.members') ? 'text-red-600' : 'text-gray-500' }} truncate">Data anggota koperasi</p>
    </div>
</a>

<a href="{{ route('admin.promos.index') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.promos') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.promos') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Diskon & Kupon</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.promos') ? 'text-red-600' : 'text-gray-500' }} truncate">Atur potongan harga belanja</p>
    </div>
</a>

<p class="px-3 mt-3.5 mb-1.5 text-xs font-bold uppercase tracking-wider text-gray-500">Pengaturan Toko</p>

<a href="{{ route('admin.profile') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.profile') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.profile') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Profil Koperasi</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.profile') ? 'text-red-600' : 'text-gray-500' }} truncate">Nama toko, alamat & QRIS</p>
    </div>
</a>

<a href="{{ route('admin.audit-logs') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.audit-logs') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.audit-logs') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Catatan Aktivitas</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.audit-logs') ? 'text-red-600' : 'text-gray-500' }} truncate">Riwayat kerja semua staf</p>
    </div>
</a>

<a href="{{ route('admin.database') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2 transition {{ str_starts_with($current, 'admin.database') ? 'bg-red-50 text-red-800 border-l-4 border-red-600 shadow-2xs' : 'text-gray-700 hover:bg-red-50/70 hover:text-red-800' }}">
    <svg class="h-5 w-5 shrink-0 {{ str_starts_with($current, 'admin.database') ? 'text-red-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
    <div class="min-w-0">
        <p class="text-[14px] font-semibold leading-snug">Cadangan Data</p>
        <p class="text-xs {{ str_starts_with($current, 'admin.database') ? 'text-red-600' : 'text-gray-500' }} truncate">Simpan & pulihkan database</p>
    </div>
</a>
