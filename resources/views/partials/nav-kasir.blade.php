{{-- Kasir Navigation --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Menu Utama</p>

<a href="{{ route('kasir.dashboard') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'kasir.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>

<a href="{{ route('kasir.pos') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'kasir.pos') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
    Kasir (POS)
</a>

<a href="{{ route('kasir.products') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'kasir.products') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
    Produk
</a>

<p class="px-3 mt-4 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Laporan</p>

<a href="{{ route('kasir.reports') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'kasir.reports') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    Laporan Penjualan
</a>
