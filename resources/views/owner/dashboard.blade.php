@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Executive Dashboard')

@section('content')
<div x-data="ownerDashboard()" x-init="loadCharts()">
    {{-- Date Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-gray-900">Selamat Datang, {{ $authUser['name'] ?? 'Owner' }} 👋</h3>
            <p class="mt-1 text-sm text-gray-500">Ringkasan bisnis Anda — {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('owner.dashboard.export.pdf') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </a>
            <a href="{{ route('owner.dashboard.export.excel') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
        </div>
    </div>

    {{-- KPI Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        {{-- Revenue --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 p-6 text-white shadow-lg shadow-emerald-200">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="absolute -right-2 -top-2 h-16 w-16 rounded-full bg-white/10"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-sm font-medium text-white/80">Pendapatan Hari Ini</p>
                </div>
                <p class="text-3xl font-bold tracking-tight">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                @php
                    $revTrend = $yesterdayRevenue > 0 ? round(($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue * 100, 1) : ($todayRevenue > 0 ? 100 : 0);
                @endphp
                <div class="mt-2 flex items-center gap-1.5">
                    @if($revTrend >= 0)
                        <svg class="h-4 w-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <span class="text-xs text-emerald-100">+{{ $revTrend }}% dari kemarin</span>
                    @else
                        <svg class="h-4 w-4 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                        <span class="text-xs text-red-200">{{ $revTrend }}% dari kemarin</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Transaction Count --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-blue-50"></div>
            <div class="absolute -right-2 -top-2 h-16 w-16 rounded-full bg-blue-50"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
                </div>
                <p class="text-3xl font-bold text-gray-900 tracking-tight">{{ $todayTxCount }}</p>
                @php
                    $txTrend = $yesterdayTxCount > 0 ? round(($todayTxCount - $yesterdayTxCount) / $yesterdayTxCount * 100, 1) : ($todayTxCount > 0 ? 100 : 0);
                @endphp
                <div class="mt-2 flex items-center gap-1.5">
                    @if($txTrend >= 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            +{{ $txTrend }}%
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            {{ $txTrend }}%
                        </span>
                    @endif
                    <span class="text-xs text-gray-400">vs kemarin</span>
                </div>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-amber-50"></div>
            <div class="absolute -right-2 -top-2 h-16 w-16 rounded-full bg-amber-50"></div>
            <div class="relative">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $lowStockCount > 0 ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-500">Stok Rendah</p>
                </div>
                <p class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-gray-900' }} tracking-tight">{{ $lowStockCount }}</p>
                <p class="mt-2 text-xs text-gray-400">Produk di bawah minimum stok</p>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Sales Trend Chart (2/3) --}}
        <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-gray-900">Tren Penjualan 7 Hari</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Pendapatan harian dalam Rupiah</p>
                </div>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <div id="salesTrendChart" class="w-full" style="min-height: 300px;">
                <div class="flex items-center justify-center h-[300px] text-gray-300">
                    <svg class="h-8 w-8 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                </div>
            </div>
        </div>

        {{-- Top Products Chart (1/3) --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-gray-900">Top 5 Produk</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Berdasarkan kuantitas hari ini</p>
                </div>
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div id="topProductsChart" class="w-full" style="min-height: 300px;">
                <div class="flex items-center justify-center h-[300px] text-gray-300">
                    <svg class="h-8 w-8 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Latest Sales + Map --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Latest 10 Sales (2/3) --}}
        <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h4 class="text-base font-bold text-gray-900">Transaksi Terakhir</h4>
                <p class="text-xs text-gray-400 mt-0.5">10 penjualan terbaru</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50/80">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID Transaksi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kasir</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($latestSales as $sale)
                        <tr class="hover:bg-emerald-50/50 transition-colors">
                            <td class="px-6 py-3.5 whitespace-nowrap text-gray-600">
                                {{ \Carbon\Carbon::createFromTimestampMs($sale->createdAtEpochMs)->format('d/m H:i') }}
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs bg-gray-100 rounded-lg px-2 py-1 text-gray-700">{{ Str::limit($sale->transactionId, 16) }}</span>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-gray-700">{{ $sale->cashier->name ?? '-' }}</td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sale->paymentMethod === 'CASH' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $sale->paymentMethod }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-right font-semibold text-gray-900">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <p class="text-sm text-gray-400">Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Koperasi Location Map (1/3) --}}
        @if($settings && $settings->latitude && $settings->longitude)
        <div class="rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h4 class="text-base font-bold text-gray-900">Lokasi Koperasi</h4>
                <p class="text-xs text-gray-400 mt-0.5">{{ $settings->koperasiName ?? 'Koperasi Desa Jajar' }}</p>
            </div>
            <div id="koperasiMap" class="w-full" style="height: 320px; z-index: 1;"></div>
            <div class="px-6 py-3 bg-gray-50/50 border-t border-gray-100">
                <p class="text-xs text-gray-500">
                    <svg class="inline h-3.5 w-3.5 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $settings->koperasiAddress ?? '-' }}
                </p>
            </div>
        </div>
        @else
        <div class="rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100 overflow-hidden flex flex-col items-center justify-center p-8">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 mb-4">
                <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-medium text-gray-400">Lokasi Belum Diatur</p>
            <p class="text-xs text-gray-300 mt-1">Atur latitude & longitude di pengaturan</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
@if($settings && $settings->latitude && $settings->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endif
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@if($settings && $settings->latitude && $settings->longitude)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endif

<script>
function ownerDashboard() {
    return {
        loadCharts() {
            fetch('{{ route("owner.dashboard.chart-data") }}')
                .then(r => r.json())
                .then(data => {
                    this.renderSalesTrend(data.salesTrend);
                    this.renderTopProducts(data.topProducts);
                })
                .catch(() => {
                    document.querySelector('#salesTrendChart').innerHTML = '<p class="text-center text-gray-400 text-sm py-12">Gagal memuat data chart</p>';
                    document.querySelector('#topProductsChart').innerHTML = '<p class="text-center text-gray-400 text-sm py-12">Gagal memuat data chart</p>';
                });

            @if($settings && $settings->latitude && $settings->longitude)
            this.initMap();
            @endif
        },

        renderSalesTrend(salesTrend) {
            const categories = salesTrend.map(s => s.date);
            const values = salesTrend.map(s => s.total);

            new ApexCharts(document.querySelector('#salesTrendChart'), {
                chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                series: [{ name: 'Pendapatan', data: values }],
                xaxis: { categories: categories, labels: { style: { fontSize: '11px', colors: '#9ca3af' } }, axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: { labels: { style: { fontSize: '11px', colors: '#9ca3af' }, formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) } },
                colors: ['#059669'],
                fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05, stops: [0, 100] } },
                stroke: { curve: 'smooth', width: 3 },
                dataLabels: { enabled: false },
                grid: { borderColor: '#f3f4f6', strokeDashArray: 4, padding: { left: 10 } },
                tooltip: { y: { formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) } },
                markers: { size: 4, colors: ['#059669'], strokeColors: '#fff', strokeWidth: 2, hover: { size: 6 } },
            }).render();
        },

        renderTopProducts(topProducts) {
            if (!topProducts || topProducts.length === 0) {
                document.querySelector('#topProductsChart').innerHTML = '<div class="flex flex-col items-center justify-center h-[300px] text-gray-300"><svg class="h-10 w-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 12H4"/></svg><p class="text-sm">Belum ada data</p></div>';
                return;
            }

            const names = topProducts.map(p => p.name);
            const quantities = topProducts.map(p => p.quantity);
            const colors = ['#059669', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0'];

            new ApexCharts(document.querySelector('#topProductsChart'), {
                chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                series: [{ name: 'Kuantitas', data: quantities }],
                plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '55%', distributed: true } },
                xaxis: { categories: names, labels: { style: { fontSize: '11px', colors: '#6b7280' } } },
                yaxis: { labels: { style: { fontSize: '11px', colors: '#374151', fontWeight: 600 } } },
                colors: colors,
                dataLabels: { enabled: true, style: { fontSize: '11px', fontWeight: 600 }, formatter: (val) => val + ' pcs' },
                legend: { show: false },
                grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                tooltip: { y: { formatter: (val) => val + ' terjual' } },
            }).render();
        },

        @if($settings && $settings->latitude && $settings->longitude)
        initMap() {
            const lat = {{ $settings->latitude }};
            const lng = {{ $settings->longitude }};
            const map = L.map('koperasiMap').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map)
                .bindPopup('<strong>{{ $settings->koperasiName ?? "Koperasi" }}</strong><br>{{ $settings->koperasiAddress ?? "" }}')
                .openPopup();

            // Fix map display after container renders
            setTimeout(() => map.invalidateSize(), 200);
        },
        @endif
    };
}
</script>
@endpush
