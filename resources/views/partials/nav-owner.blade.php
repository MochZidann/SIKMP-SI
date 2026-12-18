{{-- Owner / Pengawas Navigation (Ramah Orang Awam & Orang Tua) --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-2 text-xs font-bold uppercase tracking-wider text-gray-500">Menu Utama</p>

<a href="{{ route('owner.dashboard') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'owner.dashboard') ? 'bg-emerald-50 text-emerald-800 border-l-4 border-emerald-600 shadow-2xs' : 'text-gray-700 hover:bg-emerald-50/70 hover:text-emerald-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'owner.dashboard') ? 'text-emerald-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Beranda Pemilik</p>
        <p class="text-xs {{ str_starts_with($current, 'owner.dashboard') ? 'text-emerald-600' : 'text-gray-500' }} truncate">Ringkasan usaha hari ini</p>
    </div>
</a>

<p class="px-3 mt-5 mb-2 text-xs font-bold uppercase tracking-wider text-gray-500">Laporan Keuangan & Stok</p>

<a href="{{ route('owner.sales-report') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'owner.sales-report') ? 'bg-emerald-50 text-emerald-800 border-l-4 border-emerald-600 shadow-2xs' : 'text-gray-700 hover:bg-emerald-50/70 hover:text-emerald-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'owner.sales-report') ? 'text-emerald-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Laporan Jualan & Laba</p>
        <p class="text-xs {{ str_starts_with($current, 'owner.sales-report') ? 'text-emerald-600' : 'text-gray-500' }} truncate">Omset, modal & keuntungan</p>
    </div>
</a>

<a href="{{ route('owner.stock-report') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'owner.stock-report') ? 'bg-emerald-50 text-emerald-800 border-l-4 border-emerald-600 shadow-2xs' : 'text-gray-700 hover:bg-emerald-50/70 hover:text-emerald-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'owner.stock-report') ? 'text-emerald-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Laporan Nilai Stok</p>
        <p class="text-xs {{ str_starts_with($current, 'owner.stock-report') ? 'text-emerald-600' : 'text-gray-500' }} truncate">Nilai barang & kadaluarsa</p>
    </div>
</a>

<a href="{{ route('owner.inventory-health') }}"
   class="flex items-center gap-3.5 rounded-xl px-3.5 py-3 transition {{ str_starts_with($current, 'owner.inventory-health') ? 'bg-emerald-50 text-emerald-800 border-l-4 border-emerald-600 shadow-2xs' : 'text-gray-700 hover:bg-emerald-50/70 hover:text-emerald-800' }}">
    <svg class="h-6 w-6 shrink-0 {{ str_starts_with($current, 'owner.inventory-health') ? 'text-emerald-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
    <div class="min-w-0">
        <p class="text-[15px] font-semibold leading-snug">Barang Laris & Macet</p>
        <p class="text-xs {{ str_starts_with($current, 'owner.inventory-health') ? 'text-emerald-600' : 'text-gray-500' }} truncate">Cek barang cepat/lambat laku</p>
    </div>
</a>
