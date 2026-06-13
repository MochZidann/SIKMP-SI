@extends('layouts.app')

@section('title', 'Kesehatan Inventori')
@section('page-title', 'Kesehatan Inventori')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Analisis Kesehatan Inventori</h3>
            <p class="text-sm text-gray-500">Pemantauan nilai aset, produk kritis menipis, dan barang lambat bergerak (Dead Stock)</p>
        </div>
    </div>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        {{-- Total Asset Value --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Aset Barang</p>
                <p class="mt-2 text-xl font-bold text-gray-900">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- SKU Count --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Jenis SKU</p>
                <p class="mt-2 text-xl font-bold text-gray-900">{{ number_format($totalSku) }}</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        {{-- Low Stock Count --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Stok Menipis/Habis</p>
                <p class="mt-2 text-xl font-bold text-amber-600">{{ number_format($lowStockCount) }}</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        {{-- Dead Stock --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dead Stock (>30 Hari)</p>
                <p class="mt-2 text-xl font-bold text-red-600" title="Nilai Dead Stock: Rp {{ number_format($deadStockValue, 0, ',', '.') }}">
                    {{ number_format($deadStockCount) }} SKU
                </p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Grid split --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Asset Value by Category --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-4">
            <h3 class="font-bold text-gray-900">Pembagian Nilai Aset per Kategori</h3>
            <div class="space-y-4">
                @forelse($assetByCategory as $asset)
                    @php
                        $percentage = $totalAssetValue > 0 ? ($asset->value / $totalAssetValue) * 100 : 0;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs font-semibold text-gray-700">
                            <span>{{ $asset->category ?: 'Lain-lain' }} ({{ $asset->count }} SKU)</span>
                            <span>Rp {{ number_format($asset->value, 0, ',', '.') }} ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-emerald-600 h-full rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-6">Tidak ada data aset per kategori.</p>
                @endforelse
            </div>
        </div>

        {{-- Dead Stock Alert List --}}
        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-gray-900">Daftar Dead Stock (Tidak Bergerak >30 Hari)</h3>
                <span class="text-xs text-red-600 font-bold bg-red-50 px-2 py-0.5 rounded-full">
                    Aset Mengendap: Rp {{ number_format($deadStockValue, 0, ',', '.') }}
                </span>
            </div>
            <div class="overflow-y-auto max-h-[250px] space-y-3 pr-2 scrollbar-thin">
                @forelse($deadStockProducts as $p)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-red-50/30 border border-red-100">
                        <div>
                            <span class="font-semibold text-sm text-gray-900">{{ $p->name }}</span>
                            <span class="block text-xs text-gray-400">Barcode: {{ $p->barcode ?? '-' }} | Kategori: {{ $p->category ?? '-' }}</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-sm font-bold text-gray-900">{{ $p->stock }} pcs</span>
                            <span class="block text-xs font-semibold text-red-600">Rp {{ number_format($p->stock * $p->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-400">
                        <svg class="mx-auto h-10 w-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs mt-2">Luar biasa! Tidak ada produk dead stock terdeteksi.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Low Stock Products List Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Daftar Produk yang Harus Direstock (Stok Kritis)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-500 bg-white">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Barcode</th>
                        <th scope="col" class="px-6 py-4">Nama Barang</th>
                        <th scope="col" class="px-6 py-4">Kategori</th>
                        <th scope="col" class="px-6 py-4 text-right">Stok Saat Ini</th>
                        <th scope="col" class="px-6 py-4 text-right">Stok Minimum</th>
                        <th scope="col" class="px-6 py-4 text-right">Defisit</th>
                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse($lowStockProducts as $p)
                        @php
                            $deficit = $p->minimumStock - $p->stock;
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-500">{{ $p->barcode ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $p->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $p->category ?? 'Lain-lain' }}</td>
                            <td class="px-6 py-4 text-right font-bold {{ $p->stock <= 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $p->stock }}</td>
                            <td class="px-6 py-4 text-right">{{ $p->minimumStock }}</td>
                            <td class="px-6 py-4 text-right font-bold text-red-600">+{{ $deficit }} pcs</td>
                            <td class="px-6 py-4 text-center">
                                @if($p->stock <= 0)
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">Stok Habis</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">Stok Rendah</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="mt-2 text-sm">Hebat! Semua stok produk dalam kondisi aman.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
