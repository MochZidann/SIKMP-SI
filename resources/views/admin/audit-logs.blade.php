@extends('layouts.app')

@section('title', 'Audit Log')
@section('page-title', 'Audit Log')

@section('content')
<div x-data="{
    period: '{{ $period }}',
    init() {
        this.$watch('period', value => {
            if (value !== 'custom') {
                this.$nextTick(() => this.$refs.filterForm.submit());
            }
        });
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Log Aktivitas Sistem</h3>
            <p class="text-sm text-gray-500">Jejak audit operasi, perubahan data, dan aktivitas pengguna</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            {{-- Export excel and pdf with current filter params --}}
            <a href="{{ route('admin.audit-logs.export.excel', request()->query()) }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
            <a href="{{ route('admin.audit-logs.export.pdf', request()->query()) }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Export PDF
            </a>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-5">
        <form x-ref="filterForm" method="GET" action="{{ route('admin.audit-logs') }}" class="space-y-4">
            <div class="flex flex-col md:flex-row gap-4">
                {{-- Search query --}}
                <div class="relative flex-1">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Cari Log</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama operator, aksi, atau detail..." 
                               class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                </div>

                {{-- Period Selector --}}
                <div class="w-full md:w-56">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Periode Waktu</label>
                    <select x-model="period" name="period"
                            class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 bg-white">
                        <option value="all">Semua Waktu</option>
                        <option value="today">Hari Ini</option>
                        <option value="7d">7 Hari Terakhir</option>
                        <option value="30d">30 Hari Terakhir</option>
                        <option value="month">Bulan Ini</option>
                        <option value="custom">Pilih Rentang Tanggal</option>
                    </select>
                </div>
            </div>

            {{-- Custom Dates (Collapsible) --}}
            <div x-show="period === 'custom'" x-transition 
                 class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-gray-50 pt-4" x-cloak>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                        Terapkan Rentang Tanggal
                    </button>
                </div>
            </div>
            
            {{-- Submit on enter or manual change in search --}}
            <div class="flex items-center justify-between pt-2">
                <span class="text-xs text-gray-400">Menampilkan hasil pencarian log aktivitas.</span>
                @if($search || $period !== 'all')
                    <a href="{{ route('admin.audit-logs') }}" class="text-xs font-semibold text-red-600 hover:text-red-700 transition">Hapus semua filter</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Audit Log Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">Waktu</th>
                        <th scope="col" class="px-6 py-4">Operator</th>
                        <th scope="col" class="px-6 py-4">Aksi</th>
                        <th scope="col" class="px-6 py-4">Entitas</th>
                        <th scope="col" class="px-6 py-4">Detail Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                {{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="h-6 w-6 rounded-full bg-red-100 text-red-700 flex items-center justify-center text-[10px] font-bold">
                                        {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $log->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $actionBadge = match(strtoupper($log->action)) {
                                        'LOGIN' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                                        'LOGOUT' => 'bg-gray-50 text-gray-700 ring-gray-600/10',
                                        'CREATE' => 'bg-blue-50 text-blue-700 ring-blue-600/10',
                                        'UPDATE' => 'bg-amber-50 text-amber-700 ring-amber-600/10',
                                        'DELETE' => 'bg-red-50 text-red-700 ring-red-600/10',
                                        'IMPORT' => 'bg-purple-50 text-purple-700 ring-purple-600/10',
                                        'EXPORT' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/10',
                                        default => 'bg-gray-50 text-gray-700 ring-gray-600/10'
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-semibold ring-1 ring-inset {{ $actionBadge }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-500 uppercase">
                                {{ $log->entity }}
                            </td>
                            <td class="px-6 py-4 text-gray-700 max-w-lg break-words">
                                {{ $log->detail ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada log aktivitas ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
            <div class="border-t border-gray-100">
                <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            {{ $logs->links() }}
                        </nav>
                    </div>

                    <div class="text-sm text-gray-500">
                        Showing <span class="font-medium">{{ $logs->firstItem() }}</span>
                        to <span class="font-medium">{{ $logs->lastItem() }}</span>
                        of <span class="font-medium">{{ $logs->total() }}</span> results
                    </div>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
