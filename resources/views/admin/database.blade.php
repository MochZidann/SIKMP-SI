@extends('layouts.app')

@section('title', 'Manajemen Database')
@section('page-title', 'Database')

@section('content')
<div x-data="{
    importing: false,
    fileName: '',
    confirmImport: false,
    handleFileChange(e) {
        const file = e.target.files[0];
        if (file) {
            this.fileName = file.name;
        }
    }
}" class="space-y-6">

    {{-- Alert Caution --}}
    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 flex gap-3">
        <svg class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
            <h4 class="text-sm font-semibold text-amber-800">Perhatian Sebelum Mengimport</h4>
            <p class="text-xs text-amber-700 mt-1">Mengimport file backup (.json) akan menghapus (**truncate**) seluruh data yang ada saat ini di database Anda dan menggantinya dengan data dari file backup. Pastikan Anda telah mendownload backup database terbaru sebelum melakukan import.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Table Statistics (Left 2 cols) --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Statistik Penyimpanan Tabel</h3>
                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                        Total: {{ number_format($totalRows) }} Baris Data
                    </span>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-100">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 bg-white">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3.5">Nama Tabel</th>
                                <th scope="col" class="px-6 py-3.5 text-right">Jumlah Baris</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($stats as $stat)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 font-mono text-sm text-gray-900 font-semibold">{{ $stat['table'] }}</td>
                                    <td class="px-6 py-4 text-right font-medium text-gray-700">{{ number_format($stat['count']) }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                            Normal
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Export & Import Actions (Right 1 col) --}}
        <div class="space-y-6">
            
            {{-- Export Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h3 class="text-base font-bold text-gray-900 mb-2">Backup Database</h3>
                <p class="text-xs text-gray-500 mb-6">Unduh salinan penuh database koperasi Jajar dalam format JSON terstruktur.</p>

                <a href="{{ route('admin.database.export') }}"
                   class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 active:scale-[0.98]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download JSON Backup
                </a>
            </div>

            {{-- Import Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h3 class="text-base font-bold text-gray-900 mb-2">Restore Database</h3>
                <p class="text-xs text-gray-500 mb-6">Unggah file backup JSON untuk merestore data koperasi.</p>

                <form method="POST" action="{{ route('admin.database.import') }}" enctype="multipart/form-data" 
                      @submit="importing = true" class="space-y-4">
                    @csrf
                    
                    <div class="relative border-2 border-dashed border-gray-200 rounded-xl bg-gray-50/50 p-4 text-center cursor-pointer hover:bg-gray-50 transition">
                        <input type="file" name="backup_file" required accept="application/json" @change="handleFileChange"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        
                        <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        
                        <p class="text-xs font-semibold text-gray-700 mt-2" x-text="fileName || 'Klik untuk pilih file backup'"></p>
                        <p class="text-[10px] text-gray-400 mt-0.5" x-show="!fileName">Format .json (Maks 50MB)</p>
                    </div>

                    <button type="button" @click="confirmImport = true" :disabled="!fileName || importing"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-red-100 transition hover:bg-red-700 disabled:opacity-55 disabled:cursor-not-allowed">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3 3L22 4"/>
                        </svg>
                        <span x-text="importing ? 'Sedang Memulihkan...' : 'Restore Sekarang'"></span>
                    </button>
                    
                    {{-- Confirm Dialog Modal --}}
                    <div x-show="confirmImport" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
                        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="confirmImport = false">
                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-red-600 text-white">
                                <h3 class="font-bold text-lg">Konfirmasi Restore Database</h3>
                                <button type="button" @click="confirmImport = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="p-6 text-center space-y-4">
                                <svg class="mx-auto h-16 w-16 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-base font-bold text-gray-900">Apakah Anda Yakin?</p>
                                <p class="text-sm text-gray-500 leading-relaxed">Seluruh data koperasi saat ini akan **DIHAPUS** secara permanen dan digantikan oleh file <span class="font-semibold text-red-600" x-text="fileName"></span>. Proses ini tidak dapat dibatalkan.</p>
                            </div>
                            <div class="flex justify-end gap-3 p-6 border-t border-gray-100 bg-gray-50">
                                <button type="button" @click="confirmImport = false" class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                                <button type="submit" @click="confirmImport = false; importing = true" class="px-5 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white hover:bg-red-700 shadow-sm transition">Ya, Timpa Database</button>
                            </div>
                        </div>
                    </div>
                    
                </form>
            </div>
            
        </div>
    </div>

</div>
@endsection
