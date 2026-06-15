@extends('layouts.app')

@section('title', 'Katalog Barang')
@section('page-title', 'Katalog Barang')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Katalog Produk Koperasi</h3>
            <p class="text-sm text-gray-500">Daftar harga dan ketersediaan stok barang real-time</p>
        </div>
    </div>

    {{-- Search and Filter Form --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('kasir.products') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama barang atau scan barcode..." 
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="w-full sm:w-48">
                <select name="category" onchange="this.form.submit()"
                        class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                Filter
            </button>
            @if($search || $category)
                <a href="{{ route('kasir.products') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Products Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
        @forelse($products as $p)
            <div class="group relative flex flex-col justify-between overflow-hidden rounded-2xl bg-white border border-gray-100 p-4 shadow-sm transition-all duration-300 hover:shadow-md">
                
                {{-- Product Image / Placeholder --}}
                <div class="relative aspect-square w-full overflow-hidden rounded-xl bg-gray-50 flex items-center justify-center mb-3">
                    @if($p->imagePath && !str_starts_with($p->imagePath, '/data/'))
                        <img src="{{ str_starts_with($p->imagePath, 'http') ? $p->imagePath : asset('storage/' . $p->imagePath) }}" alt="{{ $p->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    @else
                        <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    @endif
                    
                    {{-- Category badge on top of image --}}
                    <span class="absolute top-2 left-2 inline-flex items-center rounded-md bg-white/90 backdrop-blur-sm px-2 py-0.5 text-[10px] font-medium text-gray-600 shadow-sm">
                        {{ $p->category ?? 'Lain-lain' }}
                    </span>
                </div>

                {{-- Product Info --}}
                <div class="flex-1 flex flex-col justify-between space-y-2">
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 group-hover:text-blue-600 transition line-clamp-2" title="{{ $p->name }}">
                            {{ $p->name }}
                        </h4>
                        <p class="text-[10px] font-mono text-gray-400 mt-0.5">{{ $p->barcode ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Harga Jual</p>
                        <p class="font-black text-sm text-gray-900">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                    </div>

                    {{-- Stock Indicator --}}
                    <div class="pt-2 border-t border-gray-50 flex items-center justify-between text-xs">
                        <span class="text-gray-500">Stok: <strong class="text-gray-900">{{ $p->stock }}</strong></span>
                        @if($p->stock <= 0)
                            <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-medium text-red-700 ring-1 ring-inset ring-red-600/10">HABIS</span>
                        @elseif($p->stock <= $p->minimumStock)
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-700 ring-1 ring-inset ring-amber-600/10">MENIPIS</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/10">OK</span>
                        @endif
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-gray-100 p-10 text-center text-gray-400 shadow-sm">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="mt-2 text-sm">Tidak ada produk ditemukan.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
        <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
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
@endsection
