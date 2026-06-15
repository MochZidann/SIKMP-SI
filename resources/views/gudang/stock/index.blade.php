@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page-title', 'Manajemen Stok')

@section('content')
<div x-data="stockManager()" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Kelola Stok Barang</h3>
            <p class="text-sm text-gray-500">Stok masuk dan penyesuaian stok produk</p>
        </div>
    </div>

    {{-- Search & Filter Chips --}}
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('gudang.stock') }}" class="flex flex-1 gap-3">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari produk atau barcode..."
                           class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                </div>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800">Cari</button>
            </form>

            {{-- Filter Chips --}}
            <div class="flex items-center gap-2">
                <a href="{{ route('gudang.stock', ['search' => $search, 'filter' => 'all']) }}"
                   class="rounded-full px-4 py-2 text-sm font-medium transition {{ $filter === 'all' ? 'bg-purple-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua
                </a>
                <a href="{{ route('gudang.stock', ['search' => $search, 'filter' => 'low']) }}"
                   class="rounded-full px-4 py-2 text-sm font-medium transition {{ $filter === 'low' ? 'bg-red-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    ðŸ”´ Stok Rendah
                </a>
                <a href="{{ route('gudang.stock', ['search' => $search, 'filter' => 'ok']) }}"
                   class="rounded-full px-4 py-2 text-sm font-medium transition {{ $filter === 'ok' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    ðŸŸ¢ Stok Aman
                </a>
            </div>
        </div>
    </div>

    {{-- Stock Table --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Produk</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Barcode</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Stok Saat Ini</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Stok Minimum</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                        @php
                            $isLow = $product->stock <= $product->minimumStock;
                            $isOut = $product->stock == 0;
                            $percent = $product->minimumStock > 0 ? round(($product->stock / max($product->minimumStock * 2, 1)) * 100) : 100;
                            $percent = min($percent, 100);
                        @endphp
                        <tr class="transition hover:bg-gray-50/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($product->imagePath && !str_starts_with($product->imagePath, '/data/'))
                                        <img src="{{ str_starts_with($product->imagePath, 'http') ? $product->imagePath : asset('storage/' . $product->imagePath) }}" alt="{{ $product->name }}" class="h-10 w-10 rounded-lg object-cover ring-1 ring-gray-200">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                    @endif
                                    <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($product->barcode)
                                    <code class="rounded bg-gray-100 px-2 py-1 text-xs font-mono text-gray-700">{{ $product->barcode }}</code>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($product->category)
                                    <span class="inline-flex items-center rounded-full bg-purple-50 px-2.5 py-1 text-xs font-medium text-purple-700">{{ $product->category }}</span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-lg font-bold {{ $isOut ? 'text-red-600' : ($isLow ? 'text-amber-600' : 'text-gray-900') }}">{{ $product->stock }}</span>
                                {{-- Progress bar --}}
                                <div class="mx-auto mt-1 h-1.5 w-20 rounded-full bg-gray-100">
                                    <div class="h-1.5 rounded-full transition-all duration-500 {{ $isOut ? 'bg-red-500' : ($isLow ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                         style="width: {{ $percent }}%"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600">{{ $product->minimumStock }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($isOut)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>Habis
                                    </span>
                                @elseif($isLow)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Rendah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="openStockIn({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock }})"
                                            class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100" title="Stok Masuk">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Masuk
                                    </button>
                                    <button @click="openAdjust({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock }})"
                                            class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100" title="Penyesuaian">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        Sesuaikan
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-50">
                                        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <p class="mt-3 text-sm font-medium text-gray-900">Tidak ada produk ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="border-t border-gray-100">
                <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            {{ $products->links() }}
                        </nav>
                    </div>

                    <div class="text-sm text-gray-500">
                        Showing <span class="font-medium">{{ $products->firstItem() }}</span>
                        to <span class="font-medium">{{ $products->lastItem() }}</span>
                        of <span class="font-medium">{{ $products->total() }}</span> results
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Stock In Modal --}}
    <div x-show="showStockInModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none" @keydown.escape.window="showStockInModal = false">
        <div @click.outside="showStockInModal = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
             class="w-full max-w-md rounded-2xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Stok Masuk</h3>
                        <p class="text-sm text-gray-500" x-text="modalProduct"></p>
                    </div>
                </div>
                <button @click="showStockInModal = false" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form :action="'/gudang/stock/' + modalId + '/in'" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-sm text-gray-600">Stok saat ini: <span class="font-bold text-gray-900" x-text="modalStock"></span> unit</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah Masuk <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" required min="1" placeholder="0" x-ref="stockInQty"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan</label>
                    <textarea name="note" rows="2" placeholder="Alasan stok masuk (opsional)"
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showStockInModal = false" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        Tambah Stok
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Stock Adjust Modal --}}
    <div x-show="showAdjustModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none" @keydown.escape.window="showAdjustModal = false">
        <div @click.outside="showAdjustModal = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
             class="w-full max-w-md rounded-2xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Penyesuaian Stok</h3>
                        <p class="text-sm text-gray-500" x-text="modalProduct"></p>
                    </div>
                </div>
                <button @click="showAdjustModal = false" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form :action="'/gudang/stock/' + modalId + '/adjust'" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="rounded-xl bg-gray-50 p-4">
                    <p class="text-sm text-gray-600">Stok saat ini: <span class="font-bold text-gray-900" x-text="modalStock"></span> unit</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Baru (Absolut) <span class="text-red-500">*</span></label>
                    <input type="number" name="new_stock" required min="0" placeholder="0" x-model="adjustNewStock" x-ref="adjustQty"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <template x-if="adjustNewStock !== '' && adjustNewStock !== null">
                        <p class="mt-1 text-xs" :class="(adjustNewStock - modalStock) >= 0 ? 'text-emerald-600' : 'text-red-600'">
                            Delta: <span x-text="(adjustNewStock - modalStock) >= 0 ? '+' + (adjustNewStock - modalStock) : (adjustNewStock - modalStock)"></span> unit
                        </p>
                    </template>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan</label>
                    <textarea name="note" rows="2" placeholder="Alasan penyesuaian stok (opsional)"
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showAdjustModal = false" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Sesuaikan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function stockManager() {
    return {
        showStockInModal: false,
        showAdjustModal: false,
        modalId: null,
        modalProduct: '',
        modalStock: 0,
        adjustNewStock: '',
        openStockIn(id, name, stock) {
            this.modalId = id;
            this.modalProduct = name;
            this.modalStock = stock;
            this.showStockInModal = true;
            this.$nextTick(() => this.$refs.stockInQty.focus());
        },
        openAdjust(id, name, stock) {
            this.modalId = id;
            this.modalProduct = name;
            this.modalStock = stock;
            this.adjustNewStock = stock;
            this.showAdjustModal = true;
            this.$nextTick(() => this.$refs.adjustQty.focus());
        }
    }
}
</script>
@endpush
