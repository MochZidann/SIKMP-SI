@extends('layouts.app')

@section('title', 'Retur Barang')
@section('page-title', 'Retur Barang')

@section('content')
<div x-data="returApp()" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-gray-900 leading-tight">Retur Penjualan & Barang</h3>
            <p class="text-xs text-gray-500 mt-1">Layanan pengembalian barang rusak, salah beli, atau refund dana pelanggan</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="openModal()"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                + Proses Retur Baru
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Retur --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Retur</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($totalRetur) }}</p>
                <p class="mt-1 text-[11px] text-gray-400">Transaksi</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>

        {{-- Total Refund Dana --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Dana Refund</p>
                <p class="mt-2 text-2xl font-bold text-red-600">Rp {{ number_format($totalRefund, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-gray-400">Pengembalian Kas</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        {{-- Total Qty Barang --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Barang Diretur</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($totalQty) }}</p>
                <p class="mt-1 text-[11px] text-gray-400">Item Produk</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>

        {{-- Retur Hari Ini --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Retur Hari Ini</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($todayRetur) }}</p>
                <p class="mt-1 text-[11px] text-gray-400">{{ date('d M Y') }}</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-xs p-4">
        <form method="GET" action="{{ route('kasir.retur-barang.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode retur, no transaksi, nama produk..."
                       class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-4 text-xs focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500/20">
            </div>

            <select name="solution_type" class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-blue-500 focus:outline-none">
                <option value="">Semua Solusi</option>
                <option value="REFUND_TUNAI" {{ request('solution_type') === 'REFUND_TUNAI' ? 'selected' : '' }}>Refund Tunai</option>
                <option value="TUKAR_BARANG" {{ request('solution_type') === 'TUKAR_BARANG' ? 'selected' : '' }}>Tukar Barang</option>
            </select>

            <div class="flex gap-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-blue-500 focus:outline-none">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-blue-500 focus:outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-gray-800 transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'solution_type', 'date_from', 'date_to']))
                    <a href="{{ route('kasir.retur-barang.index') }}" class="px-3 py-2 rounded-xl border border-gray-200 text-gray-600 text-xs font-medium hover:bg-gray-50 flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50/80 text-gray-500 uppercase tracking-wider text-[10px] border-b border-gray-100 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Kode Retur</th>
                        <th class="px-5 py-3.5">No. Transaksi</th>
                        <th class="px-5 py-3.5">Produk Diretur</th>
                        <th class="px-5 py-3.5">Solusi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Stok Fisik</th>
                        <th class="px-5 py-3.5">Kasir & Waktu</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-5 py-3 font-mono font-semibold text-blue-600">{{ $item->code }}</td>
                        <td class="px-5 py-3 font-mono text-gray-500">{{ $item->transaction_id }}</td>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                            <p class="text-[11px] text-gray-500">Qty: <b>{{ $item->qty }} pcs</b> @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-5 py-3">
                            @if($item->solution_type === 'REFUND_TUNAI')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                    Refund Rp {{ number_format($item->refund_amount, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    Tukar Barang
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <span class="text-gray-700">{{ str_replace('_', ' ', $item->reason) }}</span>
                            @if($item->notes)
                                <p class="text-[10px] text-gray-400 italic truncate max-w-xs">{{ $item->notes }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            @if($item->stock_action === 'RESTOCK')
                                <span class="inline-flex items-center text-[10px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                    ✓ Masuk Stok
                                </span>
                            @else
                                <span class="inline-flex items-center text-[10px] font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                    ✕ Barang Rusak/Discard
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-gray-500">
                            <p class="font-medium text-gray-700">{{ $item->cashier->name ?? 'Kasir' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('kasir.retur-barang.destroy', $item->id) }}" onsubmit="return confirm('Hapus riwayat retur ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                            Belum ada riwayat retur barang. Klik tombol <b>+ Proses Retur Baru</b> untuk melayani retur pelanggan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $items->links() }}
        </div>
        @endif
    </div>

    {{-- Modal Proses Retur Baru --}}
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4" 
         @click.self="showModal = false" style="display:none;">
        
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl overflow-hidden" 
             @keydown.escape.window="showModal = false">
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
                <div class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white font-bold text-sm">
                        ↩
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Proses Retur Barang Penjualan</h3>
                        <p class="text-[11px] text-gray-500">Pilih nomor transaksi dan barang yang ingin diretur</p>
                    </div>
                </div>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>

            <form method="POST" action="{{ route('kasir.retur-barang.store') }}" class="p-6 space-y-4">
                @csrf

                {{-- Step 1: Pilih Transaksi --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">
                        Pilih Transaksi / Struk Penjualan <span class="text-red-500">*</span>
                    </label>
                    <select x-model="selectedSaleId" @change="onSaleChange()"
                            class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                        <option value="">-- Pilih Transaksi Penjualan Terakhir --</option>
                        @foreach($recentSales as $sale)
                            <option value="{{ $sale->id }}">
                                {{ $sale->transactionId }} — Total: Rp {{ number_format($sale->total, 0, ',', '.') }} ({{ $sale->created_at->format('d/m H:i') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Hidden Inputs --}}
                <input type="hidden" name="sale_id" :value="selectedSaleId">
                <input type="hidden" name="transaction_id" :value="transactionId">
                <input type="hidden" name="product_id" :value="selectedProduct.productId">
                <input type="hidden" name="product_name" :value="selectedProduct.productName">
                <input type="hidden" name="unit_price" :value="selectedProduct.unitPrice">

                {{-- Loading indicator --}}
                <div x-show="loadingItems" class="py-4 text-center text-xs text-blue-600">
                    Memuat daftar barang dari struk...
                </div>

                {{-- Step 2: Daftar Barang di Transaksi Tersebut --}}
                <template x-if="saleItems.length > 0">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Pilih Barang yang Diretur:
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-1">
                            <template x-for="item in saleItems" :key="item.id">
                                <button type="button" @click="pickProduct(item)"
                                        :class="selectedProduct.id === item.id ? 'border-blue-500 bg-blue-50/70 text-blue-900 ring-2 ring-blue-500/20' : 'border-gray-200 bg-white hover:bg-gray-50 text-gray-800'"
                                        class="flex items-center justify-between p-3 rounded-xl border text-left transition cursor-pointer">
                                    <div>
                                        <p class="font-semibold text-xs leading-tight" x-text="item.productName"></p>
                                        <p class="text-[10px] text-gray-500 mt-0.5" x-text="'Beli: ' + item.quantity + ' pcs @ Rp ' + Number(item.unitPrice).toLocaleString('id-ID')"></p>
                                    </div>
                                    <span class="text-xs font-bold text-blue-600" x-text="'Rp ' + Number(item.lineTotal).toLocaleString('id-ID')"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Step 3: Detail Retur (Muncul jika produk sudah dipilih) --}}
                <div x-show="selectedProduct.id" class="p-4 rounded-xl bg-gray-50 border border-gray-200/80 space-y-3">
                    <div class="flex items-center justify-between text-xs pb-2 border-b border-gray-200">
                        <span>Produk Terpilih:</span>
                        <span class="font-bold text-gray-900" x-text="selectedProduct.productName"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Jumlah Diretur (Qty) <span class="text-red-500">*</span></label>
                            <input type="number" name="qty" x-model.number="returQty" min="1" :max="selectedProduct.quantity" required
                                   class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs focus:border-blue-500 bg-white">
                            <span class="text-[10px] text-gray-400" x-text="'Maksimal ' + selectedProduct.quantity + ' pcs'"></span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Opsi Solusi <span class="text-red-500">*</span></label>
                            <select name="solution_type" x-model="solutionType"
                                    class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs focus:border-blue-500 bg-white">
                                <option value="REFUND_TUNAI">Refund Uang Tunai ke Pelanggan</option>
                                <option value="TUKAR_BARANG">Tukar Barang Baru (Pengganti)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Alasan Retur <span class="text-red-500">*</span></label>
                            <select name="reason"
                                    class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs focus:border-blue-500 bg-white">
                                <option value="KEMASAN_RUSAK">Kemasan Rusak / Bocor</option>
                                <option value="KADALUARSA">Kadaluarsa / Expired</option>
                                <option value="CACAT_PRODUK">Kualitas Produk Rusak / Cacat</option>
                                <option value="SALAH_BELI">Salah Varian / Salah Beli</option>
                                <option value="LAINNYA">Alasan Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Kondisi Fisik Barang Retur</label>
                            <select name="stock_action"
                                    class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs focus:border-blue-500 bg-white">
                                <option value="RESTOCK">Masuk Stok Kembali (Layak Jual)</option>
                                <option value="DISCARD_RUSAK">Barang Rusak (Dibuang / Dimusnahkan)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Total Refund Box --}}
                    <template x-if="solutionType === 'REFUND_TUNAI'">
                        <div class="p-3 bg-red-50 rounded-lg border border-red-200 flex items-center justify-between">
                            <span class="text-xs font-semibold text-red-700">Total Uang Yang Dikembalikan:</span>
                            <span class="text-sm font-bold text-red-700" x-text="'Rp ' + (returQty * (selectedProduct.unitPrice || 0)).toLocaleString('id-ID')"></span>
                        </div>
                    </template>

                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" placeholder="Misal: Pelanggan bawa kemasan bocor..."
                               class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs focus:border-blue-500 bg-white">
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                    <button type="button" @click="showModal = false" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" :disabled="!selectedProduct.id"
                            class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold shadow-sm hover:bg-blue-700 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Proses Retur Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function returApp() {
    return {
        showModal: false,
        selectedSaleId: '',
        transactionId: '',
        loadingItems: false,
        saleItems: [],
        selectedProduct: {},
        returQty: 1,
        solutionType: 'REFUND_TUNAI',

        openModal() {
            this.showModal = true;
            this.selectedSaleId = '';
            this.transactionId = '';
            this.saleItems = [];
            this.selectedProduct = {};
            this.returQty = 1;
        },

        async onSaleChange() {
            if (!this.selectedSaleId) {
                this.saleItems = [];
                this.selectedProduct = {};
                return;
            }

            this.loadingItems = true;
            this.selectedProduct = {};
            try {
                const res = await fetch(`/kasir/retur-barang/sale-items/${this.selectedSaleId}`);
                const data = await res.json();
                this.transactionId = data.transactionId;
                this.saleItems = data.items || [];
            } catch (e) {
                console.error(e);
                alert('Gagal memuat barang transaksi.');
            } finally {
                this.loadingItems = false;
            }
        },

        pickProduct(item) {
            this.selectedProduct = item;
            this.returQty = 1;
        }
    };
}
</script>
@endsection
