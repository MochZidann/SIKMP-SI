@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div x-data="salesReport()" x-init="loadCharts()">
    {{-- Filter Tabs & Export --}}
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        {{-- Date Range Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @php $currentFilter = $filter ?? 'today'; @endphp
            @foreach([
                'today' => 'Hari Ini',
                '7d'    => '7 Hari',
                '30d'   => '30 Hari',
                'month' => 'Bulan Ini',
            ] as $key => $label)
            <a href="{{ route('owner.sales-report', ['filter' => $key]) }}"
               class="rounded-xl px-4 py-2 text-sm font-semibold transition-all {{ $currentFilter === $key ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-200' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200' }}">
                {{ $label }}
            </a>
            @endforeach

            {{-- Custom Date Picker --}}
            <div x-data="{ open: {{ $currentFilter === 'custom' ? 'true' : 'false' }} }" class="relative">
                <button @click="open = !open"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition-all {{ $currentFilter === 'custom' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-200' : 'bg-white text-gray-600 border border-gray-200 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200' }}">
                    <svg class="inline h-4 w-4 mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Kustom
                </button>
                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute left-0 top-full mt-2 z-30 rounded-xl bg-white border border-gray-200 shadow-xl p-4 w-72">
                    <form method="GET" action="{{ route('owner.sales-report') }}" class="space-y-3">
                        <input type="hidden" name="filter" value="custom">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                            <input type="date" name="start" value="{{ request('start') }}"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                            <input type="date" name="end" value="{{ request('end') }}"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                            Terapkan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Export Buttons --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('owner.sales-report.export.pdf', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </a>
            <a href="{{ route('owner.sales-report.export.excel', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
        </div>
    </div>

    {{-- Period Label --}}
    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-100 px-5 py-3">
        <p class="text-sm text-emerald-800">
            <svg class="inline h-4 w-4 mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Menampilkan data untuk periode: <strong>{{ $filterLabel }}</strong>
        </p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Revenue --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-lg shadow-gray-100 hover:shadow-xl transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendapatan</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>

        {{-- Transaction Count --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-lg shadow-gray-100 hover:shadow-xl transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaksi</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($txCount, 0, ',', '.') }}</p>
        </div>

        {{-- Items Sold --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-lg shadow-gray-100 hover:shadow-xl transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Item Terjual</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($itemsSold, 0, ',', '.') }}</p>
        </div>

        {{-- Avg Basket --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-lg shadow-gray-100 hover:shadow-xl transition-shadow">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Rata-rata Transaksi</p>
            </div>
            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($avgBasket, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Revenue Trend (2/3) --}}
        <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-gray-900">Tren Pendapatan</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Berdasarkan periode terpilih</p>
                </div>
            </div>
            <div id="revenueTrendChart" style="min-height: 320px;">
                <div class="flex items-center justify-center h-[320px] text-gray-300">
                    <svg class="h-8 w-8 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                </div>
            </div>
        </div>

        {{-- Top Products (1/3) --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-lg shadow-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-gray-900">Top 5 Produk</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Berdasarkan kuantitas terjual</p>
                </div>
            </div>
            <div id="topProductsChart" style="min-height: 320px;">
                <div class="flex items-center justify-center h-[320px] text-gray-300">
                    <svg class="h-8 w-8 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction Table --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-lg shadow-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h4 class="text-base font-bold text-gray-900">Detail Transaksi</h4>
                <p class="text-xs text-gray-400 mt-0.5">Daftar lengkap penjualan pada periode ini</p>
            </div>
            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                {{ $sales->total() }} transaksi
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50/80">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kasir</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sales as $idx => $sale)
                    <tr class="hover:bg-emerald-50/50 transition-colors">
                        <td class="px-6 py-3.5 text-gray-400 text-xs">{{ $sales->firstItem() + $idx }}</td>
                        <td class="px-6 py-3.5 whitespace-nowrap text-gray-600">
                            {{ $sale->created_at ? $sale->created_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            <span class="font-mono text-xs bg-gray-100 rounded-lg px-2 py-1 text-gray-700">{{ Str::limit($sale->transactionId, 20) }}</span>
                        </td>
                        <td class="px-6 py-3.5 whitespace-nowrap text-gray-700 font-medium">{{ $sale->cashier->name ?? '-' }}</td>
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
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="h-10 w-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-sm text-gray-400">Tidak ada transaksi pada periode ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="border-t border-gray-100 bg-gray-50/50">
            <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                <div>
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        {{ $sales->links() }}
                    </nav>
                </div>

                <div class="text-sm text-gray-500">
                    Showing <span class="font-medium">{{ $sales->firstItem() }}</span>
                    to <span class="font-medium">{{ $sales->lastItem() }}</span>
                    of <span class="font-medium">{{ $sales->total() }}</span> results
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
function salesReport() {
    return {
        loadCharts() {
            const params = new URLSearchParams(window.location.search);
            fetch('{{ route("owner.sales-report.chart-data") }}?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    this.renderRevenueTrend(data.revenueTrend);
                    this.renderTopProducts(data.topProducts);
                })
                .catch(() => {
                    document.querySelector('#revenueTrendChart').innerHTML = '<p class="text-center text-gray-400 text-sm py-12">Gagal memuat data chart</p>';
                    document.querySelector('#topProductsChart').innerHTML = '<p class="text-center text-gray-400 text-sm py-12">Gagal memuat data chart</p>';
                });
        },

        renderRevenueTrend(trend) {
            if (!trend || trend.length === 0) {
                document.querySelector('#revenueTrendChart').innerHTML = '<div class="flex items-center justify-center h-[320px] text-gray-300"><p class="text-sm">Belum ada data</p></div>';
                return;
            }

            new ApexCharts(document.querySelector('#revenueTrendChart'), {
                chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                series: [{ name: 'Pendapatan', data: trend.map(t => t.total) }],
                xaxis: { categories: trend.map(t => t.date), labels: { style: { fontSize: '11px', colors: '#9ca3af' }, rotate: -45, rotateAlways: trend.length > 14 }, axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: { labels: { style: { fontSize: '11px', colors: '#9ca3af' }, formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) } },
                colors: ['#059669'],
                fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] } },
                stroke: { curve: 'smooth', width: 3 },
                dataLabels: { enabled: false },
                grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                tooltip: { y: { formatter: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val) } },
                markers: { size: 3, colors: ['#059669'], strokeColors: '#fff', strokeWidth: 2 },
            }).render();
        },

        renderTopProducts(topProducts) {
            if (!topProducts || topProducts.length === 0) {
                document.querySelector('#topProductsChart').innerHTML = '<div class="flex flex-col items-center justify-center h-[320px] text-gray-300"><p class="text-sm">Belum ada data</p></div>';
                return;
            }

            new ApexCharts(document.querySelector('#topProductsChart'), {
                chart: { type: 'bar', height: 320, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                series: [{ name: 'Kuantitas', data: topProducts.map(p => p.quantity) }],
                plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '55%', distributed: true } },
                xaxis: { categories: topProducts.map(p => p.name), labels: { style: { fontSize: '11px', colors: '#6b7280' } } },
                yaxis: { labels: { style: { fontSize: '11px', colors: '#374151', fontWeight: 600 }, maxWidth: 120 } },
                colors: ['#059669', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0'],
                dataLabels: { enabled: true, style: { fontSize: '11px', fontWeight: 600 }, formatter: (val) => val + ' pcs' },
                legend: { show: false },
                grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                tooltip: { y: { formatter: (val) => val + ' terjual' } },
            }).render();
        },
    };
}
</script>
@endpush
