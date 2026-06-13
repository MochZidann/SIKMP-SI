{{-- Owner / Pengawas Navigation --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Menu Utama</p>

<a href="{{ route('owner.dashboard') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'owner.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>

<p class="px-3 mt-4 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Analitik</p>

<a href="{{ route('owner.sales-report') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'owner.sales-report') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
    Laporan Penjualan
</a>

<a href="{{ route('owner.stock-report') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'owner.stock-report') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    Laporan Stok
</a>

<a href="{{ route('owner.inventory-health') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'owner.inventory-health') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
    Kesehatan Inventori
</a>
