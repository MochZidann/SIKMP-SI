{{-- Admin Gudang Navigation --}}
@php $current = Route::currentRouteName(); @endphp

<p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Menu Utama</p>

<a href="{{ route('gudang.dashboard') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'gudang.dashboard') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>

<p class="px-3 mt-4 mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400">Inventori</p>

<a href="{{ route('gudang.products.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'gudang.products') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
    Produk
</a>

<a href="{{ route('gudang.categories.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'gudang.categories') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
    Kategori
</a>

<a href="{{ route('gudang.stock') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'gudang.stock') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    Stok
</a>

<a href="{{ route('gudang.reports') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with($current, 'gudang.reports') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    Laporan Mutasi
</a>


