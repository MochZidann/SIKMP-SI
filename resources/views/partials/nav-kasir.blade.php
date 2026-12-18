{{-- Kasir Navigation (Ramah Orang Awam & Orang Tua) --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-2 text-xs font-bold uppercase tracking-wider text-gray-500">Menu Utama</p>

<a href="{{ route('kasir.dashboard') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'kasir.dashboard') ? 'bg-blue-50 text-blue-800 border-l-4 border-blue-600 shadow-2xs' : 'text-gray-700 hover:bg-blue-50/70 hover:text-blue-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'kasir.dashboard') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Beranda</p>
        <p class="text-xs {{ str_starts_with($current, 'kasir.dashboard') ? 'text-blue-600' : 'text-gray-500' }} truncate">Ringkasan jualan hari ini</p>
    </div>
</a>

<a href="{{ route('kasir.pos') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'kasir.pos') ? 'bg-blue-50 text-blue-800 border-l-4 border-blue-600 shadow-2xs' : 'text-gray-700 hover:bg-blue-50/70 hover:text-blue-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'kasir.pos') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Kasir / Jualan</p>
        <p class="text-xs {{ str_starts_with($current, 'kasir.pos') ? 'text-blue-600' : 'text-gray-500' }} truncate">Layani pembeli & cetak struk</p>
    </div>
</a>

<a href="{{ route('kasir.products') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'kasir.products') ? 'bg-blue-50 text-blue-800 border-l-4 border-blue-600 shadow-2xs' : 'text-gray-700 hover:bg-blue-50/70 hover:text-blue-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'kasir.products') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Daftar Barang</p>
        <p class="text-xs {{ str_starts_with($current, 'kasir.products') ? 'text-blue-600' : 'text-gray-500' }} truncate">Cek harga & sisa stok</p>
    </div>
</a>

<p class="px-3 mt-5 mb-2 text-xs font-bold uppercase tracking-wider text-gray-500">Laporan & Retur</p>

<a href="{{ route('kasir.reports') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'kasir.reports') ? 'bg-blue-50 text-blue-800 border-l-4 border-blue-600 shadow-2xs' : 'text-gray-700 hover:bg-blue-50/70 hover:text-blue-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'kasir.reports') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Laporan Jualan</p>
        <p class="text-xs {{ str_starts_with($current, 'kasir.reports') ? 'text-blue-600' : 'text-gray-500' }} truncate">Catatan omset harian</p>
    </div>
</a>

<a href="{{ route('kasir.retur-barang.index') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'kasir.retur-barang') ? 'bg-blue-50 text-blue-800 border-l-4 border-blue-600 shadow-2xs' : 'text-gray-700 hover:bg-blue-50/70 hover:text-blue-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'kasir.retur-barang') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Retur Barang</p>
        <p class="text-xs {{ str_starts_with($current, 'kasir.retur-barang') ? 'text-blue-600' : 'text-gray-500' }} truncate">Pengembalian / tukar barang</p>
    </div>
</a>
