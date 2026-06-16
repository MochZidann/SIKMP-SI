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
            <button type="button" @click="startCameraScanner('global')" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Scan Barcode
            </button>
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
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-10 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                <button type="button" @click.prevent="startCameraScanner('global')" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-purple-600 transition" title="Scan Barcode Kamera">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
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
        <div @click.outside="if (!showPhotoModal && !showCameraScannerModal) showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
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
                        <div class="relative">
                            <input type="text" name="barcode" x-model="form.barcode" placeholder="Scan atau ketik barcode"
                                   class="w-full rounded-xl border border-gray-200 pl-4 pr-10 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                            <button type="button" @click.prevent="startCameraScanner('form')" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-purple-600 transition" title="Scan Barcode Kamera">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </button>
                        </div>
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

                    {{-- Upload / Capture Gambar Card --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Produk</label>
                        
                        {{-- Hidden Input --}}
                        <input type="file" id="product-image-file" name="image" accept="image/jpeg,image/png,image/webp" @change="handleFileChange($event)" class="hidden">
                        
                        {{-- Dropzone / Preview Area --}}
                        <div class="relative w-full min-h-[160px] border-2 border-dashed border-gray-200 rounded-2xl bg-gray-50/50 hover:bg-gray-50/80 transition flex flex-col items-center justify-center p-4">
                            
                            {{-- State 1: No Image --}}
                            <div x-show="!capturedImagePreview && (!form.imagePath || form.imagePath.startsWith('/data/'))" class="text-center space-y-3">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <p class="font-medium text-gray-700">Belum ada gambar produk</p>
                                    <p class="mt-0.5">Pilih berkas dari perangkat Anda atau ambil foto baru</p>
                                </div>
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" @click.prevent="document.getElementById('product-image-file').click()" 
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition">
                                        Pilih Berkas
                                    </button>
                                    <button type="button" @click.prevent="startPhotoCapture()" 
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 bg-purple-50 px-3 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-100 transition">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Ambil Foto
                                    </button>
                                </div>
                            </div>

                            {{-- State 2: Has Image (Preview) --}}
                            <div x-show="capturedImagePreview || (form.imagePath && !form.imagePath.startsWith('/data/'))" class="w-full flex flex-col sm:flex-row items-center gap-4">
                                <div class="relative shrink-0 w-24 h-24 rounded-xl overflow-hidden ring-1 ring-gray-200 bg-white">
                                    <img :src="capturedImagePreview ? capturedImagePreview : (form.imagePath && !form.imagePath.startsWith('/data/') ? (form.imagePath.startsWith('http') ? form.imagePath : '/storage/' + form.imagePath) : '')" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 text-center sm:text-left space-y-1">
                                    <p class="text-xs font-semibold text-gray-700" x-text="capturedImagePreview ? 'Pratinjau Foto Baru' : 'Gambar Saat Ini'"></p>
                                    <p class="text-[11px] text-gray-500" x-text="capturedImagePreview ? 'Gambar berhasil dipotret/dipilih dari perangkat' : 'Gambar produk yang saat ini terdaftar di database'"></p>
                                    <div class="flex items-center justify-center sm:justify-start gap-2 pt-1.5">
                                        <button type="button" @click.prevent="document.getElementById('product-image-file').click()" 
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition">
                                            Ubah File
                                        </button>
                                        <button type="button" @click.prevent="startPhotoCapture()" 
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-purple-200 bg-purple-50 px-2.5 py-1.5 text-xs font-semibold text-purple-700 hover:bg-purple-100 transition">
                                            Ambil Ulang
                                        </button>
                                        <button type="button" @click.prevent="clearImage()" 
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <p class="mt-1 text-[11px] text-gray-400">Format JPG, PNG, atau WebP. Maksimal ukuran file 2MB.</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5 mt-5">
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

    {{-- ── CAMERA SCANNER MODAL ── --}}
    <div x-show="showCameraScannerModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/70 backdrop-blur-sm" @click.self="stopCameraScanner()" style="display:none; z-index: 9999 !important;">
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl p-6" @keydown.escape.window="stopCameraScanner()">
            
            {{-- Modal Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Scan Barcode Kamera</h3>
                        <p class="text-xs text-gray-500">Pindai barcode menggunakan kamera HP</p>
                    </div>
                </div>
                <button @click="stopCameraScanner()" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Scanner Viewport --}}
            <div class="relative w-full aspect-square rounded-2xl bg-black overflow-hidden shadow-inner border border-gray-800 flex items-center justify-center">
                <div id="gudang-camera-reader" class="w-full h-full object-cover"></div>
                
                {{-- Green laser scanner line animation --}}
                <div class="absolute inset-x-0 h-1 bg-green-500/80 shadow-[0_0_8px_rgba(34,197,94,0.8)] pointer-events-none animation-laser"></div>
                
                {{-- Target Box Overlay --}}
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-2/3 h-1/2 border-2 border-dashed border-white/50 rounded-xl relative shadow-[0_0_0_9999px_rgba(0,0,0,0.5)]">
                        <div class="absolute -top-1 -left-1 w-4 h-4 border-t-4 border-l-4 border-green-500 rounded-tl-sm"></div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 border-t-4 border-r-4 border-green-500 rounded-tr-sm"></div>
                        <div class="absolute -bottom-1 -left-1 w-4 h-4 border-b-4 border-l-4 border-green-500 rounded-bl-sm"></div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 border-b-4 border-r-4 border-green-500 rounded-br-sm"></div>
                    </div>
                </div>
            </div>

            {{-- Scanning Status / Message --}}
            <div class="mt-4 text-center">
                <template x-if="scannerStatus">
                    <p class="text-xs font-semibold py-1.5 px-3 rounded-full inline-block"
                       :class="scannerStatusType === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : (scannerStatusType === 'error' ? 'bg-red-50 text-red-700 border border-red-100' : 'bg-gray-100 text-gray-600')">
                        <span x-text="scannerStatus"></span>
                    </p>
                </template>
            </div>

            {{-- Camera Controls --}}
            <div class="mt-4 space-y-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Pilih Kamera</label>
                    <select id="gudang-camera-select" class="w-full rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs focus:border-purple-500 focus:outline-none focus:ring-1 focus:ring-purple-500/20">
                        <option value="">Mengambil kamera...</option>
                    </select>
                </div>
                
                <button @click="stopCameraScanner()" class="w-full rounded-xl bg-gray-100 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                    Tutup Kamera
                </button>
            </div>
        </div>
    </div>

    {{-- ── PHOTO CAPTURE MODAL ── --}}
    <div x-show="showPhotoModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black/70 backdrop-blur-sm" @click.self="closePhotoCapture()" style="display:none; z-index: 9999 !important;">
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl p-6" @keydown.escape.window="closePhotoCapture()">
            
            {{-- Modal Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Ambil Foto Produk</h3>
                        <p class="text-xs text-gray-500">Foto barang secara langsung menggunakan kamera HP</p>
                    </div>
                </div>
                <button @click="closePhotoCapture()" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Video stream viewport --}}
            <div class="relative w-full aspect-video rounded-2xl bg-black overflow-hidden shadow-inner border border-gray-800 flex items-center justify-center">
                <video id="photo-video" autoplay playsinline class="w-full h-full object-cover"></video>
            </div>
            
            <canvas id="photo-canvas" class="hidden"></canvas>

            {{-- Camera Selection --}}
            <div class="mt-4">
                <label class="block text-xs font-medium text-gray-500 mb-1">Pilih Kamera</label>
                <select id="photo-camera-select" class="w-full rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs focus:border-purple-500 focus:outline-none focus:ring-1 focus:ring-purple-500/20">
                    <option value="">Mengambil kamera...</option>
                </select>
            </div>

            {{-- Controls --}}
            <div class="mt-5 flex gap-3">
                <button type="button" @click="closePhotoCapture()" class="flex-1 rounded-xl border border-gray-200 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="button" @click="capturePhoto()" class="flex-1 rounded-xl bg-purple-600 py-3 text-sm font-bold text-white hover:bg-purple-700 transition">
                    Ambil Foto
                </button>
            </div>
        </div>
    </div>

    <style>
    @keyframes laser {
        0%, 100% { top: 10%; }
        50% { top: 90%; }
    }
    .animation-laser {
        position: absolute;
        animation: laser 2s infinite linear;
    }
    </style>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
function productManager() {
    return {
        // Modals
        showModal: false,
        showDeleteModal: false,
        isEditing: false,
        editId: null,
        deleteId: null,
        deleteName: '',
        
        // Barcode camera
        showCameraScannerModal: false,
        scannerStatus: '',
        scannerStatusType: '',
        gudangHtml5QrCode: null,
        cameraTargetField: 'global', // 'global' or 'form'

        // Photo capture
        showPhotoModal: false,
        capturedImagePreview: '',
        photoStream: null,

        // Bluetooth HID Scanner
        barcodeBuffer: '',
        lastKeyTime: 0,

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

        init() {
            this.setupBarcodeListener();
        },

        handleFileChange(e) {
            const file = e.target.files[0];
            if (file) {
                this.capturedImagePreview = URL.createObjectURL(file);
            } else {
                this.capturedImagePreview = '';
            }
        },

        clearImage() {
            this.capturedImagePreview = '';
            const fileInput = document.getElementById('product-image-file');
            if (fileInput) fileInput.value = '';
            this.form.imagePath = '';
        },

        openCreateModal(prefilledBarcode = '') {
            this.isEditing = false;
            this.editId = null;
            this.capturedImagePreview = '';
            this.form = { barcode: prefilledBarcode, name: '', category: '', category_id: '', price: '', purchasePrice: '', stock: '', minimumStock: '', expiredDate: '', imagePath: '' };
            this.showModal = true;
            
            // Reset image input file selector
            const fileInput = document.getElementById('product-image-file');
            if (fileInput) fileInput.value = '';
        },

        openEditModal(id, product) {
            this.isEditing = true;
            this.editId = id;
            this.capturedImagePreview = '';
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
            
            const fileInput = document.getElementById('product-image-file');
            if (fileInput) fileInput.value = '';
        },

        confirmDelete(id, name) {
            this.deleteId = id;
            this.deleteName = name;
            this.showDeleteModal = true;
        },

        // Beep Audio
        playBeep() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                oscillator.type = 'sine';
                oscillator.frequency.value = 1000;
                gainNode.gain.setValueAtTime(0.3, audioCtx.currentTime);
                
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.12);
            } catch (e) {
                console.error('Audio beep failed:', e);
            }
        },

        // Camera Scanner Barcode
        async startCameraScanner(target) {
            this.cameraTargetField = target;
            this.showCameraScannerModal = true;
            this.scannerStatus = 'Mengakses kamera...';
            this.scannerStatusType = 'info';
            this.$nextTick(async () => {
                try {
                    if (typeof Html5Qrcode === 'undefined') {
                        throw new Error('Pustaka pemindai (Html5Qrcode) gagal dimuat dari server. Silakan muat ulang halaman atau periksa koneksi internet Anda.');
                    }
                    const cameras = await Html5Qrcode.getCameras();
                    const select = document.getElementById('gudang-camera-select');
                    if (select) {
                        select.innerHTML = '';
                        if (cameras && cameras.length > 0) {
                            cameras.forEach((camera, i) => {
                                const opt = document.createElement('option');
                                opt.value = camera.id;
                                opt.text = camera.label || `Kamera ${i + 1}`;
                                select.appendChild(opt);
                            });
                            
                            let selectedCameraId = cameras[0].id;
                            const backCam = cameras.find(c => c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear') || c.label.toLowerCase().includes('environment'));
                            if (backCam) {
                                selectedCameraId = backCam.id;
                                select.value = backCam.id;
                            }
                            
                            select.onchange = async (e) => {
                                await this.restartCameraScan(e.target.value);
                            };
                            
                            await this.startCameraScan(selectedCameraId);
                        } else {
                            this.scannerStatus = 'Kamera tidak ditemukan.';
                            this.scannerStatusType = 'error';
                        }
                    }
                } catch (err) {
                    console.error('Failed to get cameras:', err);
                    this.scannerStatus = 'Gagal mengakses kamera: ' + err.message;
                    this.scannerStatusType = 'error';
                }
            });
        },

        async startCameraScan(cameraId) {
            if (this.gudangHtml5QrCode) {
                await this.gudangHtml5QrCode.stop().catch(() => {});
            }
            this.gudangHtml5QrCode = new Html5Qrcode("gudang-camera-reader");
            this.scannerStatus = 'Arahkan kamera ke barcode';
            this.scannerStatusType = 'info';
            
            await this.gudangHtml5QrCode.start(
                cameraId,
                {
                    fps: 10,
                    qrbox: { width: 280, height: 160 }
                },
                (decodedText) => {
                    this.playBeep();
                    this.handleCameraBarcodeScanned(decodedText);
                },
                () => {
                    // error ignored
                }
            ).catch(err => {
                this.scannerStatus = 'Gagal menyalakan scanner: ' + err.message;
                this.scannerStatusType = 'error';
            });
        },

        async restartCameraScan(cameraId) {
            this.scannerStatus = 'Mengalihkan kamera...';
            this.scannerStatusType = 'info';
            try {
                if (this.gudangHtml5QrCode) {
                    await this.gudangHtml5QrCode.stop();
                }
                await this.startCameraScan(cameraId);
            } catch (err) {
                this.scannerStatus = 'Gagal mengalihkan kamera: ' + err.message;
                this.scannerStatusType = 'error';
            }
        },

        async stopCameraScanner() {
            this.showCameraScannerModal = false;
            if (this.gudangHtml5QrCode) {
                try {
                    await this.gudangHtml5QrCode.stop();
                } catch (e) {}
                this.gudangHtml5QrCode = null;
            }
        },

        async handleCameraBarcodeScanned(barcode) {
            if (this.cameraTargetField === 'form') {
                this.form.barcode = barcode;
                this.scannerStatus = 'Barcode terbaca: ' + barcode;
                this.scannerStatusType = 'success';
                this.autofillDemoProduct(barcode);
                setTimeout(() => {
                    this.stopCameraScanner();
                }, 800);
            } else {
                // Global scan: fetch from server
                this.scannerStatus = 'Mengecek server...';
                this.scannerStatusType = 'info';
                try {
                    const res = await fetch(`/gudang/products/barcode/${barcode}`);
                    const data = await res.json();
                    
                    if (data.found) {
                        this.scannerStatus = 'Produk ditemukan! Membuka edit form...';
                        this.scannerStatusType = 'success';
                        setTimeout(() => {
                            this.stopCameraScanner();
                            this.openEditModal(data.product.id, data.product);
                        }, 1000);
                    } else {
                        this.scannerStatus = 'Produk baru! Membuka form tambah...';
                        this.scannerStatusType = 'success';
                        setTimeout(() => {
                            this.stopCameraScanner();
                            this.openCreateModal(barcode);
                            this.autofillDemoProduct(barcode);
                        }, 1000);
                    }
                } catch (err) {
                    this.scannerStatus = 'Koneksi error: ' + err.message;
                    this.scannerStatusType = 'error';
                }
            }
        },

        autofillDemoProduct(barcode) {
            const demos = {
                "8997009510123": { name: "Susu Kotak UHT 250ml", category: "Minuman", category_id: "", price: 6000, purchasePrice: 4800, stock: 50, minimumStock: 10 },
                "8992753021408": { name: "Indomie Goreng", category: "Makanan", category_id: "", price: 3500, purchasePrice: 2800, stock: 100, minimumStock: 20 },
                "8998009010214": { name: "Kopi Instan Sachet", category: "Minuman", category_id: "", price: 2000, purchasePrice: 1500, stock: 150, minimumStock: 30 }
            };
            const data = demos[barcode];
            if (data) {
                this.form.name = data.name;
                this.form.category = data.category;
                this.form.price = data.price;
                this.form.purchasePrice = data.purchasePrice;
                this.form.stock = data.stock;
                this.form.minimumStock = data.minimumStock;
                alert("Barcode Demo Terdeteksi! Mengisi form otomatis.");
            }
        },

        // Web Camera Capture Photo
        async startPhotoCapture() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Akses kamera tidak didukung di browser ini. Pastikan Anda membuka web menggunakan koneksi HTTPS dan memberikan izin kamera.');
                return;
            }
            
            this.showPhotoModal = true;
            
            this.$nextTick(async () => {
                try {
                    // Trigger permission prompt
                    const tempStream = await navigator.mediaDevices.getUserMedia({ video: true });
                    tempStream.getTracks().forEach(track => track.stop());

                    // Enumerate camera devices
                    const devices = await navigator.mediaDevices.enumerateDevices();
                    const videoDevices = devices.filter(d => d.kind === 'videoinput');
                    
                    const select = document.getElementById('photo-camera-select');
                    if (select) {
                        select.innerHTML = '';
                        if (videoDevices.length > 0) {
                            videoDevices.forEach((device, i) => {
                                const opt = document.createElement('option');
                                opt.value = device.deviceId;
                                opt.text = device.label || `Kamera ${i + 1}`;
                                select.appendChild(opt);
                            });
                            
                            let selectedDeviceId = videoDevices[0].deviceId;
                            const backCam = videoDevices.find(d => d.label.toLowerCase().includes('back') || d.label.toLowerCase().includes('rear') || d.label.toLowerCase().includes('environment'));
                            if (backCam) {
                                selectedDeviceId = backCam.deviceId;
                                select.value = backCam.deviceId;
                            }
                            
                            select.onchange = async (e) => {
                                await this.startPhotoCameraStream(e.target.value);
                            };
                            
                            await this.startPhotoCameraStream(selectedDeviceId);
                        } else {
                            alert('Tidak ada kamera yang ditemukan.');
                        }
                    }
                } catch (err) {
                    alert('Gagal mengakses kamera: ' + err.message + '\nPastikan izin kamera sudah diberikan.');
                    this.closePhotoCapture();
                }
            });
        },

        async startPhotoCameraStream(deviceId) {
            if (this.photoStream) {
                this.photoStream.getTracks().forEach(track => track.stop());
            }
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { deviceId: { exact: deviceId } }
                });
                this.photoStream = stream;
                const video = document.getElementById('photo-video');
                if (video) {
                    video.srcObject = stream;
                }
            } catch (err) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                    this.photoStream = stream;
                    const video = document.getElementById('photo-video');
                    if (video) {
                        video.srcObject = stream;
                    }
                } catch (e) {
                    alert('Gagal menyalakan video: ' + e.message);
                }
            }
        },

        capturePhoto() {
            const video = document.getElementById('photo-video');
            const canvas = document.getElementById('photo-canvas');
            if (video && canvas) {
                let w = video.videoWidth || 640;
                let h = video.videoHeight || 480;
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                canvas.toBlob(blob => {
                    const file = new File([blob], "captured_product.jpg", { type: "image/jpeg" });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    
                    const fileInput = document.getElementById('product-image-file');
                    if (fileInput) {
                        fileInput.files = dataTransfer.files;
                        fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    
                    this.capturedImagePreview = URL.createObjectURL(blob);
                    this.closePhotoCapture();
                }, 'image/jpeg', 0.9);
            }
        },

        closePhotoCapture() {
            this.showPhotoModal = false;
            if (this.photoStream) {
                this.photoStream.getTracks().forEach(track => track.stop());
                this.photoStream = null;
            }
        },

        // Bluetooth HID Scanner Support
        setupBarcodeListener() {
            let barcodeTimeout;
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Shift' || e.key === 'Control' || e.key === 'Alt' || e.key === 'Meta') {
                    return;
                }

                const now = Date.now();
                const timeDiff = now - this.lastKeyTime;
                this.lastKeyTime = now;

                if (e.key === 'Enter') {
                    if (this.barcodeBuffer.length >= 3) {
                        e.preventDefault();
                        e.stopPropagation();
                        const scanned = this.barcodeBuffer;
                        this.barcodeBuffer = '';
                        clearTimeout(barcodeTimeout);
                        
                        this.playBeep();
                        
                        if (this.showModal) {
                            // If modal is open, fill barcode field
                            this.form.barcode = scanned;
                            this.autofillDemoProduct(scanned);
                        } else {
                            // If modal is closed, trigger global lookup
                            this.handleGlobalBarcodeLookup(scanned);
                        }

                        // Clear inputs kotor
                        if (document.activeElement && (document.activeElement.tagName === 'INPUT' || document.activeElement.tagName === 'TEXTAREA')) {
                            if (document.activeElement.value.includes(scanned) || scanned.includes(document.activeElement.value)) {
                                document.activeElement.value = '';
                                document.activeElement.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        }
                    }
                    return;
                }

                if (e.key.length === 1) {
                    if (this.barcodeBuffer.length === 0 || timeDiff < 50) {
                        this.barcodeBuffer += e.key;
                        
                        clearTimeout(barcodeTimeout);
                        barcodeTimeout = setTimeout(() => {
                            this.barcodeBuffer = '';
                        }, 100);
                    } else {
                        this.barcodeBuffer = e.key;
                        clearTimeout(barcodeTimeout);
                        barcodeTimeout = setTimeout(() => {
                            this.barcodeBuffer = '';
                        }, 100);
                    }
                }
            });
        },

        async handleGlobalBarcodeLookup(barcode) {
            try {
                const res = await fetch(`/gudang/products/barcode/${barcode}`);
                const data = await res.json();
                if (data.found) {
                    this.openEditModal(data.product.id, data.product);
                } else {
                    this.openCreateModal(barcode);
                    this.autofillDemoProduct(barcode);
                }
            } catch (err) {
                console.error(err);
            }
        }
    }
}
</script>
@endpush
