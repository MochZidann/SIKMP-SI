@extends('layouts.app')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
<div x-data="productManager()" class="space-y-6">

    {{-- Header Bar --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Daftar Produk</h3>
            <p class="text-sm text-gray-500">Kelola semua produk inventori koperasi</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('gudang.products.export.excel') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
            <button @click="openCreateModal()" class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Produk
            </button>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
        <form method="GET" action="{{ route('gudang.products.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama produk atau barcode..."
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
            </div>
            <select name="category" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                <option value="">Semua Kategori</option>
                @foreach($distinctCategories as $cat)
                    <option value="{{ $cat }}" {{ $categoryFilter === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter
            </button>
            @if($search || $categoryFilter)
                <a href="{{ route('gudang.products.index') }}" class="inline-flex items-center gap-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Product Table --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Produk</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Barcode</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Harga Jual</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Harga Beli</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Stok</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Kadaluarsa</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                        @php
                            $isLow = $product->stock <= $product->minimumStock;
                            $isOut = $product->stock == 0;
                            $isExpired = $product->expiredDateEpochMs && $product->expiredDateEpochMs < (time() * 1000);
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
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        @if($isExpired)
                                            <span class="text-xs text-red-500 font-medium">âš  Kadaluarsa</span>
                                        @endif
                                    </div>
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
                            <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-sm text-gray-600">Rp {{ number_format($product->purchasePrice ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($isOut)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                        {{ $product->stock }}
                                    </span>
                                @elseif($isLow)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $product->stock }}</span>
                                @endif
                                <p class="text-[10px] text-gray-400 mt-0.5">min: {{ $product->minimumStock }}</p>
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-gray-600">
                                @if($product->expiredDateEpochMs)
                                    <span class="{{ $isExpired ? 'text-red-600 font-medium' : '' }}">
                                        {{ date('d/m/Y', $product->expiredDateEpochMs / 1000) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="openEditModal({{ $product->id }}, {{ json_encode($product) }})" class="rounded-lg p-2 text-gray-400 transition hover:bg-purple-50 hover:text-purple-600" title="Edit">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button @click="confirmDelete({{ $product->id }}, '{{ addslashes($product->name) }}')" class="rounded-lg p-2 text-gray-400 transition hover:bg-red-50 hover:text-red-600" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-50">
                                        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <p class="mt-3 text-sm font-medium text-gray-900">Tidak ada produk</p>
                                    <p class="mt-1 text-xs text-gray-500">Klik "Tambah Produk" untuk menambahkan produk baru.</p>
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

    {{-- Create/Edit Modal --}}
    <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none" @keydown.escape.window="showModal = false">
        <div @click.outside="showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
             class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-xl">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 py-4 rounded-t-2xl">
                <h3 class="text-lg font-semibold text-gray-900" x-text="isEditing ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                <button @click="showModal = false" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form :action="isEditing ? '{{ route('gudang.products.index') }}/' + editId : '{{ route('gudang.products.store') }}'" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    {{-- Barcode --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Barcode</label>
                        <input type="text" name="barcode" x-model="form.barcode" placeholder="Scan atau ketik barcode"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                        @error('barcode') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required placeholder="Nama produk"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                        <select name="category_id" x-model="form.category_id"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nama Kategori manual --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kategori (manual)</label>
                        <input type="text" name="category" x-model="form.category" placeholder="Atau ketik kategori baru"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                    </div>

                    {{-- Harga Jual --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" x-model="form.price" required min="0" placeholder="0"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                        @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    {{-- Harga Beli --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Beli (Rp)</label>
                        <input type="number" name="purchasePrice" x-model="form.purchasePrice" min="0" placeholder="0"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Awal <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" x-model="form.stock" :disabled="isEditing" required min="0" placeholder="0"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20 disabled:bg-gray-100 disabled:cursor-not-allowed">
                        <p x-show="isEditing" class="mt-1 text-xs text-amber-600">Stok hanya bisa diubah melalui menu Stok</p>
                    </div>

                    {{-- Stok Minimum --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Minimum <span class="text-red-500">*</span></label>
                        <input type="number" name="minimumStock" x-model="form.minimumStock" required min="0" placeholder="0"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                    </div>

                    {{-- Tanggal Kadaluarsa --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Kadaluarsa</label>
                        <input type="date" name="expiredDate" x-model="form.expiredDate"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                    </div>

                    {{-- Upload Gambar --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Produk</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-purple-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-purple-700 transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                        <p class="mt-1 text-xs text-gray-400">JPG, PNG, WebP. Maks 2MB.</p>
                    </div>
                </div>

                {{-- Image Preview for Edit --}}
                <div x-show="isEditing && form.imagePath && !form.imagePath.startsWith('/data/')" class="flex items-center gap-3">
                    <img :src="form.imagePath && form.imagePath.startsWith('http') ? form.imagePath : '/storage/' + form.imagePath" class="h-16 w-16 rounded-xl object-cover ring-1 ring-gray-200">
                    <p class="text-xs text-gray-500">Gambar saat ini. Upload baru untuk mengganti.</p>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">
                    <button type="button" @click="showModal = false" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                        <span x-text="isEditing ? 'Simpan Perubahan' : 'Tambah Produk'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none">
        <div @click.outside="showDeleteModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Hapus Produk</h3>
                    <p class="text-sm text-gray-500">Yakin ingin menghapus <strong x-text="deleteName"></strong>?</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button @click="showDeleteModal = false" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                <form :action="'{{ route('gudang.products.index') }}/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">Hapus Produk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function productManager() {
    return {
        showModal: false,
        showDeleteModal: false,
        isEditing: false,
        editId: null,
        deleteId: null,
        deleteName: '',
        form: {
            barcode: '',
            name: '',
            category: '',
            category_id: '',
            price: '',
            purchasePrice: '',
            stock: '',
            minimumStock: '',
            expiredDate: '',
            imagePath: '',
        },
        openCreateModal() {
            this.isEditing = false;
            this.editId = null;
            this.form = { barcode: '', name: '', category: '', category_id: '', price: '', purchasePrice: '', stock: '', minimumStock: '', expiredDate: '', imagePath: '' };
            this.showModal = true;
        },
        openEditModal(id, product) {
            this.isEditing = true;
            this.editId = id;
            this.form = {
                barcode: product.barcode || '',
                name: product.name || '',
                category: product.category || '',
                category_id: product.category_id || '',
                price: product.price || '',
                purchasePrice: product.purchasePrice || '',
                stock: product.stock || '',
                minimumStock: product.minimumStock || '',
                expiredDate: product.expiredDateEpochMs ? new Date(product.expiredDateEpochMs).toISOString().split('T')[0] : '',
                imagePath: product.imagePath || '',
            };
            this.showModal = true;
        },
        confirmDelete(id, name) {
            this.deleteId = id;
            this.deleteName = name;
            this.showDeleteModal = true;
        }
    }
}
</script>
@endpush
