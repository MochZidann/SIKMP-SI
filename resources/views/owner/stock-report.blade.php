@extends('layouts.app')

@section('title', 'Laporan Mutasi Stok')
@section('page-title', 'Mutasi Stok')

@section('content')
<div x-data="{
    filter: '{{ $filter }}',
    init() {
        this.$watch('filter', value => {
            if (value !== 'custom') {
                this.$nextTick(() => this.$refs.filterForm.submit());
            }
        });
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Analisis Mutasi Stok Barang</h3>
            <p class="text-sm text-gray-500">Jejak aliran masuk dan keluar persediaan koperasi (Laporan Owner)</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('owner.stock-report.export.excel', request()->query()) }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
            <a href="{{ route('owner.stock-report.export.pdf', request()->query()) }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Export PDF
            </a>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form x-ref="filterForm" method="GET" action="{{ route('owner.stock-report') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                {{-- Filter range select --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Periode Waktu</label>
                    <select x-model="filter" name="filter"
                            class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        <option value="today">Hari Ini</option>
                        <option value="7d">7 Hari Terakhir</option>
                        <option value="30d">30 Hari Terakhir</option>
                        <option value="month">Bulan Ini</option>
                        <option value="custom">Pilih Tanggal</option>
                    </select>
                </div>

                {{-- Type select --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Tipe Mutasi</label>
                    <select name="type" onchange="this.form.submit()"
                            class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        <option value="">Semua Tipe</option>
                        <option value="IN" {{ request('type') === 'IN' ? 'selected' : '' }}>Stok Masuk (IN)</option>
                        <option value="OUT" {{ request('type') === 'OUT' ? 'selected' : '' }}>Stok Keluar (OUT)</option>
                        <option value="SALE" {{ request('type') === 'SALE' ? 'selected' : '' }}>Penjualan (SALE)</option>
                        <option value="ADJUST" {{ request('type') === 'ADJUST' ? 'selected' : '' }}>Penyesuaian (ADJUST)</option>
                    </select>
                </div>

                {{-- Category select --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Kategori</label>
                    <select name="category" onchange="this.form.submit()"
                            class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Custom dates selection --}}
            <div x-show="filter === 'custom'" x-transition 
                 class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-gray-50 pt-4" x-cloak>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Dari Tanggal</label>
                    <input type="date" name="start" value="{{ request('start') }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="end" value="{{ request('end') }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        Terapkan Tanggal
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        {{-- Total In --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Stok Masuk</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">+{{ number_format($totalIn) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-6l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Total Out --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Stok Keluar</p>
                <p class="mt-2 text-2xl font-bold text-red-600">-{{ number_format($totalOut) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19l7-7 7 7"/>
                </svg>
            </div>
        </div>

        {{-- Net Delta --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Perubahan Bersih (Net)</p>
                <p class="mt-2 text-2xl font-bold {{ $netDelta >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
                    {{ $netDelta >= 0 ? '+' : '' }}{{ number_format($netDelta) }}
                </p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $netDelta >= 0 ? 'bg-indigo-50 text-indigo-600' : 'bg-red-50 text-red-600' }}">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ApexCharts grouped bar chart --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <h3 class="text-base font-bold text-gray-900 mb-4 font-sans">Tren Aliran Stok (IN vs OUT)</h3>
        <div id="ownerStockChart" class="w-full h-80"></div>
    </div>

    {{-- Mutations List Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Log Riwayat Mutasi</h3>
            <span class="text-xs text-gray-400">Periode: {{ $filterLabel }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Waktu</th>
                        <th scope="col" class="px-6 py-4">Nama Barang</th>
                        <th scope="col" class="px-6 py-4">Kategori</th>
                        <th scope="col" class="px-6 py-4 text-center">Tipe</th>
                        <th scope="col" class="px-6 py-4 text-right">Perubahan (pcs)</th>
                        <th scope="col" class="px-6 py-4">Petugas</th>
                        <th scope="col" class="px-6 py-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse($mutations as $m)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                {{ date('d M Y, H:i', $m->createdAtEpochMs / 1000) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-900">{{ $m->product->name ?? 'Produk Dihapus' }}</span>
                                <span class="block text-xs font-mono text-gray-400">{{ $m->product->barcode ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                    {{ $m->product->category ?? 'Lain-lain' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @php
                                    $typeBadge = match(strtoupper($m->type)) {
                                        'IN' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                                        'SALE' => 'bg-blue-50 text-blue-700 ring-blue-600/10',
                                        'ADJUST' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
                                        'OUT' => 'bg-red-50 text-red-700 ring-red-600/10',
                                        default => 'bg-gray-50 text-gray-700 ring-gray-600/10'
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $typeBadge }}">
                                    {{ $m->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap font-semibold">
                                @if($m->quantityDelta > 0)
                                    <span class="text-emerald-600">+{{ number_format($m->quantityDelta) }}</span>
                                @else
                                    <span class="text-red-600">{{ number_format($m->quantityDelta) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                {{ $m->user->name ?? 'Sistem' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                {{ $m->note ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada catatan mutasi persediaan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($mutations->hasPages())
            <div class="border-t border-gray-100 bg-gray-50/50">
                <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            {{ $mutations->links() }}
                        </nav>
                    </div>

                    <div class="text-sm text-gray-500">
                        Showing <span class="font-medium">{{ $mutations->firstItem() }}</span>
                        to <span class="font-medium">{{ $mutations->lastItem() }}</span>
                        of <span class="font-medium">{{ $mutations->total() }}</span> results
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
    document.addEventListener('DOMContentLoaded', function() {
        const queryParams = new URLSearchParams(window.location.search);
        
        fetch('{{ route('owner.stock-report.chart-data') }}?' + queryParams.toString())
            .then(res => res.json())
            .then(data => {
                const chartData = data.dailyMovements;
                
                const options = {
                    chart: {
                        type: 'bar',
                        height: 320,
                        toolbar: { show: false },
                        fontFamily: 'Inter, sans-serif'
                    },
                    colors: ['#059669', '#EF4444'], // Emerald (IN), Red (OUT)
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '55%',
                            borderRadius: 4
                        },
                    },
                    dataLabels: { enabled: false },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    series: [{
                        name: 'Stok Masuk (IN)',
                        data: chartData.map(d => d.in)
                    }, {
                        name: 'Stok Keluar (OUT)',
                        data: chartData.map(d => d.out)
                    }],
                    xaxis: {
                        categories: chartData.map(d => d.date),
                        labels: {
                            style: { colors: '#6B7280', fontSize: '11px' }
                        }
                    },
                    yaxis: {
                        title: { text: 'Jumlah Barang', style: { color: '#6B7280' } },
                        labels: {
                            style: { colors: '#6B7280' }
                        }
                    },
                    fill: { opacity: 1 },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " pcs";
                            }
                        }
                    },
                    grid: {
                        borderColor: '#F3F4F6',
                        strokeDashArray: 4
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        labels: { colors: '#374151' }
                    }
                };

                const chart = new ApexCharts(document.querySelector("#ownerStockChart"), options);
                chart.render();
            })
            .catch(err => console.error('Error loading chart:', err));
    });
</script>
@endpush
