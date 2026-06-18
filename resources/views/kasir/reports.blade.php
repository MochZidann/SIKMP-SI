@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div x-data="{
    showReceipt: false,
    receiptData: null,
    async openReceipt(id) {
        try {
            const res = await fetch(`/kasir/pos/receipt/${id}`);
            if (res.ok) {
                this.receiptData = await res.json();
                this.showReceipt = true;
            } else {
                alert('Gagal mengambil data struk.');
            }
        } catch (err) {
            console.error(err);
            alert('Kesalahan jaringan.');
        }
    },
    formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Laporan Penjualan Anda</h3>
            <p class="text-sm text-gray-500">Rekapitulasi omset, jumlah transaksi, dan diskon transaksi Anda</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.reports.export.pdf', request()->query()) }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Unduh PDF Laporan
            </a>
        </div>
    </div>

    {{-- Date Filters Card --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('kasir.reports') }}" class="flex flex-col sm:flex-row items-end gap-3">
            <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Filter
                </button>
                <a href="{{ route('kasir.reports') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Hari Ini
                </a>
            </div>
        </form>
    </div>

    {{-- Summary KPIs: urutan alur logika finansial kiri → kanan --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">

        {{-- 1. Transaksi Sukses --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaksi Sukses</p>
                <p class="mt-2 text-xl font-bold text-gray-900">{{ number_format($totalTransactions) }}</p>
                <p class="mt-1 text-xs text-gray-400">transaksi</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        {{-- 2. Total Omset (Pendapatan Kotor) --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Omset</p>
                <p class="mt-2 text-xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-gray-400">Qty × Harga Jual</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- 3. Total HPP (Modal Keluar) --}}
        <div class="rounded-2xl bg-white border border-orange-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-orange-400 uppercase tracking-wider">Total HPP</p>
                <p class="mt-2 text-xl font-bold text-orange-600">Rp {{ number_format($totalHpp, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-gray-400">Qty × Harga Beli</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-500 shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        {{-- 4. Laba Kotor = Omset - HPP - Diskon --}}
        <div class="rounded-2xl bg-white border border-emerald-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-500 uppercase tracking-wider">Laba Kotor</p>
                <p class="mt-2 text-xl font-bold text-emerald-600">Rp {{ number_format($labaKotor, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-gray-400">Omset − HPP − Diskon</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>

        {{-- 5. Total Diskon --}}
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Diskon</p>
                <p class="mt-2 text-xl font-bold text-red-500">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-gray-400">margin terpakai promo</p>
            </div>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-500 shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- ApexCharts Chart --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <h3 class="text-base font-bold text-gray-900 mb-4">Grafik Omset Penjualan Harian</h3>
        <div id="revenueChart" class="w-full h-72"></div>
    </div>

    {{-- Sales History Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Riwayat Penjualan Anda</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-500 bg-white">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Waktu</th>
                        <th scope="col" class="px-6 py-4">ID Transaksi</th>
                        <th scope="col" class="px-6 py-4 text-center">Metode Bayar</th>
                        <th scope="col" class="px-6 py-4 text-right">Subtotal</th>
                        <th scope="col" class="px-6 py-4 text-right">Potongan</th>
                        <th scope="col" class="px-6 py-4 text-right">Pajak</th>
                        <th scope="col" class="px-6 py-4 text-right">Total Transaksi</th>
                        <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs whitespace-nowrap text-gray-500">
                                {{ date('d M Y, H:i', $sale->createdAtEpochMs / 1000) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-blue-600">
                                {{ $sale->transactionId }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $sale->paymentMethod === 'TUNAI' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/10' : ($sale->paymentMethod === 'TRANSFER' ? 'bg-blue-50 text-blue-700 ring-blue-600/10' : 'bg-purple-50 text-purple-700 ring-purple-600/10') }}">
                                    {{ $sale->paymentMethod }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-gray-700 font-medium">
                                Rp {{ number_format($sale->subtotal, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-red-600 font-medium">
                                {{ $sale->discount > 0 ? '-Rp ' . number_format($sale->discount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-gray-500">
                                {{ $sale->tax > 0 ? 'Rp ' . number_format($sale->tax, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-gray-900 font-bold">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <button @click="openReceipt({{ $sale->id }})" 
                                        class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition shadow-sm">
                                    Detail Struk
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada transaksi ditemukan pada periode ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($sales->hasPages())
            <div class="border-t border-gray-100 bg-gray-50/50">
                <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            {{ $sales->links() }}
                        </nav>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Receipt Detail Modal --}}
    <div x-show="showReceipt" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
        <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="showReceipt = false">
            
            {{-- Header --}}
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-blue-600 text-white">
                <h3 class="font-bold">Detail Transaksi</h3>
                <button @click="showReceipt = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            {{-- Receipt Content (Thermal Simulator) --}}
            <div class="p-6 overflow-y-auto max-h-[500px] font-mono text-xs text-gray-800 space-y-4 bg-amber-50/20" x-if="receiptData">
                <template x-if="receiptData">
                    <div>
                        <div class="text-center space-y-1">
                            <h4 class="font-bold text-sm text-gray-900 uppercase" x-text="receiptData.settings?.koperasiName || 'KOPERASI DESA JAJAR'"></h4>
                            <p class="text-[10px] text-gray-500" x-text="receiptData.settings?.koperasiAddress || 'Jalan Desa Jajar'"></p>
                            <p class="text-[10px] text-gray-500" x-text="`Telp: ${receiptData.settings?.koperasiPhone || '-'}`"></p>
                        </div>
                        
                        <div class="border-b border-dashed border-gray-300 my-3"></div>
                        
                        <div class="space-y-1 text-gray-600">
                            <div class="flex justify-between">
                                <span>No. Transaksi:</span>
                                <span class="font-bold text-gray-900" x-text="receiptData.sale.transactionId"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tanggal:</span>
                                <span x-text="new Date(receiptData.sale.createdAtEpochMs).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' })"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Kasir:</span>
                                <span x-text="receiptData.sale.cashier?.name || 'Kasir'"></span>
                            </div>
                        </div>

                        <div class="border-b border-dashed border-gray-300 my-3"></div>

                        {{-- Items list --}}
                        <div class="space-y-2">
                            <template x-for="item in receiptData.sale.items" :key="item.id">
                                <div>
                                    <div class="font-semibold text-gray-900" x-text="item.productName"></div>
                                    <div class="flex justify-between text-gray-600 mt-0.5">
                                        <span x-text="`${item.quantity} x ${formatRupiah(item.unitPrice)}`"></span>
                                        <span x-text="formatRupiah(item.lineTotal)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="border-b border-dashed border-gray-300 my-3"></div>

                        {{-- Totals --}}
                        <div class="space-y-1 font-semibold">
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span x-text="formatRupiah(receiptData.sale.subtotal)"></span>
                            </div>
                            <template x-if="receiptData.sale.discount > 0">
                                <div class="flex justify-between text-red-600">
                                    <span>Potongan Diskon:</span>
                                    <span x-text="`-${formatRupiah(receiptData.sale.discount)}`"></span>
                                </div>
                            </template>
                            <template x-if="receiptData.sale.tax > 0">
                                <div class="flex justify-between">
                                    <span>Pajak:</span>
                                    <span x-text="formatRupiah(receiptData.sale.tax)"></span>
                                </div>
                            </template>
                            <div class="border-b border-gray-200 my-1"></div>
                            <div class="flex justify-between text-sm font-black text-gray-900">
                                <span>TOTAL:</span>
                                <span x-text="formatRupiah(receiptData.sale.total)"></span>
                            </div>
                        </div>

                        <div class="border-b border-dashed border-gray-300 my-3"></div>

                        {{-- Payment Info --}}
                        <div class="space-y-1 text-gray-600">
                            <div class="flex justify-between">
                                <span>Metode Pembayaran:</span>
                                <span class="font-bold text-gray-800" x-text="receiptData.sale.paymentMethod"></span>
                            </div>
                        </div>

                        <div class="text-center mt-6 text-[10px] text-gray-400">
                            --- Terima Kasih ---
                        </div>
                    </div>
                </template>
            </div>

            {{-- Footer --}}
            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex gap-2">
                <button @click="showReceipt = false" 
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Tutup
                </button>
                <template x-if="receiptData">
                    <a :href="`/kasir/reports/receipt/${receiptData.sale.id}`"
                       class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-600 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 shadow-sm transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Unduh Struk PDF
                    </a>
                </template>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const queryParams = new URLSearchParams(window.location.search);
        
        fetch('{{ route('kasir.reports.chart-data') }}?' + queryParams.toString())
            .then(res => res.json())
            .then(data => {
        const options = {
            chart: {
                type: 'area',
                height: 280,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif',
                sparkline: { enabled: false }
            },
            // TAMBAHKAN INI UNTUK ANGKA DI ATAS TITIK GRAFIK
            dataLabels: {
                enabled: true,
                style: { fontSize: '10px', colors: ['#2563EB'] },
                formatter: function(val) {
                    if (val >= 1000000000) return (val / 1000000000).toFixed(1) + ' M';
                    if (val >= 1000000) return (val / 1000000).toFixed(1) + ' Jt';
                    if (val >= 1000) return (val / 1000).toFixed(0) + ' Rb';
                    return val;
                }
            },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#2563EB'],
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05, stops: [0, 90, 100] }
            },
            series: [{
                name: 'Pendapatan (Rp)',
                data: data.map(d => d.revenue)
            }],
            xaxis: {
                categories: data.map(d => d.date),
                labels: { style: { colors: '#6B7280', fontSize: '11px' } }
            },
            yaxis: {
                labels: {
                    style: { colors: '#6B7280' },
                    // FORMAT SINGKAT UNTUK SISI KIRI (Y-AXIS)
                    formatter: function(val) {
                        if (val >= 1000000) return (val / 1000000).toFixed(1) + ' jt';
                        if (val >= 1000) return (val / 1000).toFixed(0) + ' rb';
                        return val;
                    }
                }
            },
            tooltip: {
                y: {
                    // TOOLTIP TETAP LENGKAP SAAT DI-HOVER
                    formatter: function (val) {
                        return 'Rp ' + Number(val).toLocaleString('id-ID');
                    }
                }
            },
            grid: { borderColor: '#F3F4F6', strokeDashArray: 4 }
        };
                const chart = new ApexCharts(document.querySelector("#revenueChart"), options);
                chart.render();
            })
            .catch(err => console.error('Error loading chart:', err));
    });
</script>
@endpush
