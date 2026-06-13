@extends('layouts.app')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div x-data="categoryManager()" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Daftar Kategori</h3>
            <p class="text-sm text-gray-500">Kelola kategori produk untuk klasifikasi inventori</p>
        </div>
        <button @click="openCreate()" class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </button>
    </div>

    {{-- Search --}}
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
        <form method="GET" action="{{ route('gudang.categories.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kategori..."
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20">
            </div>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800">
                Cari
            </button>
            @if($search)
                <a href="{{ route('gudang.categories.index') }}" class="inline-flex items-center gap-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Category Grid --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($categories as $category)
            <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md hover:ring-purple-200">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-600 transition group-hover:bg-purple-600 group-hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ $category->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $category->products_count }} produk</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 opacity-0 transition group-hover:opacity-100">
                        <button @click="openEdit({{ $category->id }}, '{{ addslashes($category->name) }}')" class="rounded-lg p-2 text-gray-400 transition hover:bg-purple-50 hover:text-purple-600" title="Edit">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button @click="confirmDelete({{ $category->id }}, '{{ addslashes($category->name) }}', {{ $category->products_count }})" class="rounded-lg p-2 text-gray-400 transition hover:bg-red-50 hover:text-red-600" title="Hapus">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                @if($category->createdAtEpochMs)
                    <p class="mt-3 text-[10px] text-gray-400">Dibuat: {{ date('d M Y', $category->createdAtEpochMs / 1000) }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center rounded-2xl bg-white py-16 shadow-sm ring-1 ring-gray-100">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-purple-50">
                    <svg class="h-8 w-8 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <p class="mt-3 text-sm font-medium text-gray-900">Belum ada kategori</p>
                <p class="mt-1 text-xs text-gray-500">Mulai dengan menambahkan kategori pertama.</p>
            </div>
        @endforelse
    </div>

    @if($categories->hasPages())
        <div class="mt-4">
            <div class="flex flex-col items-center justify-center gap-4 px-4 py-4 sm:px-6">
                <div>
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        {{ $categories->links() }}
                    </nav>
                </div>

                <div class="text-sm text-gray-500">
                    Showing <span class="font-medium">{{ $categories->firstItem() }}</span>
                    to <span class="font-medium">{{ $categories->lastItem() }}</span>
                    of <span class="font-medium">{{ $categories->total() }}</span> results
                </div>
            </div>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none" @keydown.escape.window="showModal = false">
        <div @click.outside="showModal = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
             class="w-full max-w-md rounded-2xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900" x-text="isEditing ? 'Edit Kategori' : 'Tambah Kategori Baru'"></h3>
                <button @click="showModal = false" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form :action="isEditing ? '{{ route('gudang.categories.index') }}/' + editId : '{{ route('gudang.categories.store') }}'" method="POST" class="p-6">
                @csrf
                <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="name" x-model="categoryName" required placeholder="Contoh: Makanan, Minuman, ATK..."
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm transition focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20"
                           x-ref="nameInput">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="button" @click="showModal = false" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                        <span x-text="isEditing ? 'Simpan' : 'Tambah'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none">
        <div @click.outside="showDeleteModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Hapus Kategori</h3>
                    <p class="text-sm text-gray-500">
                        Yakin ingin menghapus kategori <strong x-text="deleteName"></strong>?
                    </p>
                    <p x-show="deleteProductCount > 0" class="mt-1 text-xs text-red-500 font-medium">
                        ⚠ Kategori ini memiliki <span x-text="deleteProductCount"></span> produk dan tidak bisa dihapus.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button @click="showDeleteModal = false" class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">Batal</button>
                <form :action="'{{ route('gudang.categories.index') }}/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" :disabled="deleteProductCount > 0" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function categoryManager() {
    return {
        showModal: false,
        showDeleteModal: false,
        isEditing: false,
        editId: null,
        categoryName: '',
        deleteId: null,
        deleteName: '',
        deleteProductCount: 0,
        openCreate() {
            this.isEditing = false;
            this.editId = null;
            this.categoryName = '';
            this.showModal = true;
            this.$nextTick(() => this.$refs.nameInput.focus());
        },
        openEdit(id, name) {
            this.isEditing = true;
            this.editId = id;
            this.categoryName = name;
            this.showModal = true;
            this.$nextTick(() => this.$refs.nameInput.focus());
        },
        confirmDelete(id, name, productCount) {
            this.deleteId = id;
            this.deleteName = name;
            this.deleteProductCount = productCount;
            this.showDeleteModal = true;
        }
    }
}
</script>
@endpush
