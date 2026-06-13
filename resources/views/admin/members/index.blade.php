@extends('layouts.app')

@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Anggota')

@section('content')
<div x-data="{
    showCreate: false,
    showEdit: false,
    showDelete: false,
    editMember: { id: '', name: '', phone: '', address: '' },
    deleteMember: { id: '', name: '', memberNo: '' },
    async openEdit(id) {
        try {
            const res = await fetch(`/admin/members/${id}/edit`);
            if (res.ok) {
                this.editMember = await res.json();
                this.showEdit = true;
            } else {
                alert('Gagal mengambil data anggota.');
            }
        } catch (err) {
            console.error(err);
            alert('Kesalahan jaringan.');
        }
    },
    openDelete(id, name, memberNo) {
        this.deleteMember = { id, name, memberNo };
        this.showDelete = true;
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Daftar Anggota</h3>
            <p class="text-sm text-gray-500">Kelola semua data anggota koperasi Desa Jajar</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.members.export.excel') }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
            <a href="{{ route('admin.members.export.pdf') }}" 
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Export PDF
            </a>
            <button @click="showCreate = true" 
                    class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-red-200 transition hover:bg-red-700 hover:shadow-md active:scale-[0.98]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Anggota
            </button>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, No. Anggota, atau telepon..." 
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" onchange="this.form.submit()" 
                        class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 bg-white">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                Filter
            </button>
            @if($search || $status)
                <a href="{{ route('admin.members.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Members Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">No. Anggota</th>
                        <th scope="col" class="px-6 py-4">Nama</th>
                        <th scope="col" class="px-6 py-4">Telepon</th>
                        <th scope="col" class="px-6 py-4">Alamat</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                    @forelse($members as $member)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 font-mono font-medium text-red-600">{{ $member->memberNo }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $member->name }}</td>
                            <td class="px-6 py-4">{{ $member->phone ?? '-' }}</td>
                            <td class="px-6 py-4 max-w-xs truncate">{{ $member->address ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-1 text-xs font-medium {{ $member->isActive ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $member->isActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ $member->isActive ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Toggle Active Button --}}
                                    <form method="POST" action="{{ route('admin.members.toggle-active', $member->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $member->isActive ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-50 hover:text-gray-700 transition">
                                            @if($member->isActive)
                                                <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                </svg>
                                            @else
                                                <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @endif
                                        </button>
                                    </form>
                                    
                                    {{-- Edit Button --}}
                                    <button @click="openEdit({{ $member->id }})" 
                                            class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-50 hover:text-gray-700 transition">
                                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    {{-- Delete Button --}}
                                    <button @click="openDelete({{ $member->id }}, '{{ $member->name }}', '{{ $member->memberNo }}')" 
                                            class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-50 hover:text-gray-700 transition">
                                        <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="mt-2 text-sm">Tidak ada data anggota ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($members->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                    <div>
                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            {{ $members->links() }}
                        </nav>
                    </div>

                    <div class="text-sm text-gray-500">
                        Showing <span class="font-medium">{{ $members->firstItem() }}</span>
                        to <span class="font-medium">{{ $members->lastItem() }}</span>
                        of <span class="font-medium">{{ $members->total() }}</span> results
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="showCreate = false">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-red-600 text-white">
                <h3 class="font-bold text-lg">Tambah Anggota Baru</h3>
                <button @click="showCreate = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.members.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nomor Telepon</label>
                    <input type="text" name="phone" placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Alamat</label>
                    <textarea name="address" rows="3" placeholder="Alamat lengkap tempat tinggal..."
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showCreate = false" class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white hover:bg-red-700 shadow-sm shadow-red-200 hover:shadow transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="showEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="showEdit = false">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-red-600 text-white">
                <h3 class="font-bold text-lg">Edit Anggota</h3>
                <button @click="showEdit = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="`/admin/members/${editMember.id}`" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">No. Anggota</label>
                    <input type="text" :value="editMember.memberNo" disabled 
                           class="w-full rounded-xl border border-gray-100 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required :value="editMember.name" @input="editMember.name = $event.target.value"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nomor Telepon</label>
                    <input type="text" name="phone" :value="editMember.phone" @input="editMember.phone = $event.target.value"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Alamat</label>
                    <textarea name="address" rows="3" :value="editMember.address" @input="editMember.address = $event.target.value"
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showEdit = false" class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white hover:bg-red-700 shadow-sm shadow-red-200 hover:shadow transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDelete" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="showDelete = false">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-red-600 text-white">
                <h3 class="font-bold text-lg">Hapus Anggota</h3>
                <button @click="showDelete = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="`/admin/members/${deleteMember.id}`" class="p-6 space-y-4">
                @csrf
                @method('DELETE')
                <div class="text-center py-2">
                    <svg class="mx-auto h-16 w-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="mt-4 text-base font-semibold text-gray-900">Apakah Anda yakin ingin menghapus?</p>
                    <p class="mt-2 text-sm text-gray-500">Anggota <span class="font-semibold text-red-600" x-text="`${deleteMember.name} (${deleteMember.memberNo})`"></span> akan dihapus secara permanen dari sistem.</p>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showDelete = false" class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white hover:bg-red-700 shadow-sm shadow-red-200 transition">Hapus Permanen</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
