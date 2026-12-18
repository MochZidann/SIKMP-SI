@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Today Revenue --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pendapatan Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-2 -right-2 h-20 w-20 rounded-full bg-blue-50 opacity-50"></div>
        </div>

        {{-- Today Transactions --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Jumlah Transaksi</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($todayTransactions, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-2 -right-2 h-20 w-20 rounded-full bg-emerald-50 opacity-50"></div>
        </div>

        {{-- Items Sold --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Item Terjual</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($todayItems, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100">
                    <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-2 -right-2 h-20 w-20 rounded-full bg-amber-50 opacity-50"></div>
        </div>

        {{-- Avg Transaction --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Rata-rata Transaksi</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100">
                    <svg class="h-6 w-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-2 -right-2 h-20 w-20 rounded-full bg-violet-50 opacity-50"></div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- POS Shortcut --}}
        <a href="{{ route('kasir.pos') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 p-6 shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
            <div class="relative z-10">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm mb-4">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white">Kasir / Layani Pembeli</h3>
                <p class="mt-1 text-sm text-blue-100">Catat belanjaan & cetak struk pembayaran</p>
                <div class="mt-4 flex items-center text-sm font-semibold text-white group-hover:text-white transition">
                    Mulai Jualan Sekarang
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-4 -right-4 h-32 w-32 rounded-full bg-white/10"></div>
            <div class="absolute -top-4 -right-8 h-24 w-24 rounded-full bg-white/5"></div>
        </a>

        {{-- Reports Shortcut --}}
        <a href="{{ route('kasir.reports') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 p-6 shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
            <div class="relative z-10">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm mb-4">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white">Laporan Jualan</h3>
                <p class="mt-1 text-sm text-emerald-100">Lihat catatan omset & struk harian</p>
                <div class="mt-4 flex items-center text-sm font-semibold text-white group-hover:text-white transition">
                    Buka Laporan
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-4 -right-4 h-32 w-32 rounded-full bg-white/10"></div>
        </a>

        {{-- Products Shortcut --}}
        <a href="{{ route('kasir.products') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 to-violet-700 p-6 shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
            <div class="relative z-10">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm mb-4">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white">Daftar Barang</h3>
                <p class="mt-1 text-sm text-violet-100">Cek harga jual & sisa stok barang</p>
                <div class="mt-4 flex items-center text-sm font-semibold text-white group-hover:text-white transition">
                    Lihat Daftar Barang
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>
            <div class="absolute -bottom-4 -right-4 h-32 w-32 rounded-full bg-white/10"></div>
        </a>
    </div>

    {{-- Low Stock Alert + Recent Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Low Stock Alert --}}
        @if($lowStockCount > 0)
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100">
                    <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-800">Stok Rendah</p>
                    <p class="text-xs text-amber-600">{{ $lowStockCount }} produk perlu restock</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Recent Transactions --}}
        <div class="lg:col-span-{{ $lowStockCount > 0 ? '2' : '3' }} rounded-2xl bg-white border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">Transaksi Terakhir</h3>
                <a href="{{ route('kasir.reports') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Semua →</a>
            </div>
            @if($recentSales->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID Transaksi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Metode</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentSales as $sale)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-3">
                                <span class="text-sm font-mono font-medium text-gray-900">{{ $sale->transactionId }}</span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sale->paymentMethod === 'TUNAI' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $sale->paymentMethod }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-right text-sm text-gray-500">
                                {{ $sale->created_at ? $sale->created_at->format('H:i') : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                <svg class="h-12 w-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                <p class="text-sm">Belum ada transaksi hari ini</p>
                <a href="{{ route('kasir.pos') }}" class="mt-2 text-sm font-medium text-blue-600 hover:text-blue-700">Buka Kasir →</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
