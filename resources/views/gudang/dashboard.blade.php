@extends('layouts.app')

@section('title', 'Dashboard Gudang')
@section('page-title', 'Dashboard Gudang')

@section('content')
<div class="space-y-6">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Total SKU --}}
        <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-purple-50 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Total SKU</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($totalSku) }}</p>
                <p class="mt-1 text-xs text-gray-400">Jenis produk terdaftar</p>
            </div>
        </div>

        {{-- Total Stok --}}
        <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-blue-50 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Total Stok</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($totalStock) }}</p>
                <p class="mt-1 text-xs text-gray-400">Unit barang tersedia</p>
            </div>
        </div>

        {{-- Kategori --}}
        <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-emerald-50 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Kategori</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($categoryCount) }}</p>
                <p class="mt-1 text-xs text-gray-400">Grup produk aktif</p>
            </div>
        </div>

        {{-- Stok Rendah --}}
        <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-red-50 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <p class="mt-4 text-sm font-medium text-gray-500">Stok Rendah</p>
                <p class="mt-1 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ number_format($lowStockCount) }}</p>
                <p class="mt-1 text-xs text-gray-400">Perlu restock segera</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        {{-- Restock Alerts --}}
        <div class="lg:col-span-3 rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900">Peringatan Restock</h3>
                    @if($lowStockCount > 0)
                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">{{ $lowStockCount }} item</span>
                    @endif
                </div>
                <a href="{{ route('gudang.stock', ['filter' => 'low']) }}" class="text-sm font-medium text-purple-600 hover:text-purple-700">Lihat Semua →</a>
            </div>

            @if($restockAlerts->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50">
                        <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="mt-3 text-sm font-medium text-gray-900">Semua stok aman!</p>
                    <p class="mt-1 text-xs text-gray-500">Tidak ada produk yang perlu restock saat ini.</p>
                </div>
            @else
                <div class="max-h-96 overflow-y-auto">
                    <table class="w-full">
                        <thead class="sticky top-0 bg-gray-50/95 backdrop-blur-sm">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Produk</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Stok</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Minimum</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Defisit</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($restockAlerts as $item)
                                @php
                                    $deficit = $item->minimumStock - $item->stock;
                                    $isCritical = $item->stock == 0;
                                    $isWarning = $item->stock > 0 && $item->stock <= $item->minimumStock;
                                @endphp
                                <tr class="transition hover:bg-gray-50/50">
                                    <td class="px-6 py-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $item->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $item->barcode ?? '-' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="text-sm font-bold {{ $isCritical ? 'text-red-600' : 'text-amber-600' }}">{{ $item->stock }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $item->minimumStock }}</td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="text-sm font-semibold text-red-600">-{{ $deficit }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($isCritical)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                                Habis
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Rendah
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Latest Activity --}}
        <div class="lg:col-span-2 rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900">Aktivitas Terbaru</h3>
                </div>
                <a href="{{ route('gudang.reports') }}" class="text-sm font-medium text-purple-600 hover:text-purple-700">Laporan →</a>
            </div>

            @if($latestMovements->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-50">
                        <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <p class="mt-3 text-sm text-gray-500">Belum ada aktivitas stok.</p>
                </div>
            @else
                <div class="max-h-96 overflow-y-auto divide-y divide-gray-50">
                    @foreach($latestMovements as $mv)
                        <div class="flex items-start gap-3 px-6 py-3 transition hover:bg-gray-50/50">
                            @if($mv->quantityDelta > 0)
                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                                </div>
                            @else
                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $mv->product->name ?? 'Produk Dihapus' }}</p>
                                <div class="mt-0.5 flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-full px-1.5 py-0.5 text-xs font-semibold {{ $mv->quantityDelta > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $mv->quantityDelta > 0 ? '+' : '' }}{{ $mv->quantityDelta }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium text-gray-600">{{ $mv->type }}</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400">
                                    {{ $mv->createdAtEpochMs ? \Carbon\Carbon::createFromTimestampMs($mv->createdAtEpochMs)->diffForHumans() : '-' }}
                                    @if($mv->user) · {{ $mv->user->name }} @endif
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Connection Status --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" x-data="{ online: navigator.onLine }" x-init="
        window.addEventListener('online', () => online = true);
        window.addEventListener('offline', () => online = false);
    ">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl" :class="online ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600'">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="online" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/>
                    <path x-show="!online" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m0 0l-12.728-12.728m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium" :class="online ? 'text-emerald-700' : 'text-red-700'" x-text="online ? 'Terhubung ke Jaringan' : 'Tidak Ada Koneksi'"></p>
                <p class="text-xs text-gray-400" x-text="online ? 'Dashboard terhubung dan data bisa disinkronkan.' : 'Periksa koneksi internet Anda.'"></p>
            </div>
        </div>
    </div>
</div>
@endsection
