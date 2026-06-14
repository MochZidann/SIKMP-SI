@extends('layouts.app')

@section('title', 'Konfigurasi Promo')
@section('page-title', 'Konfigurasi Promo')

@section('content')
<div x-data="{
    showCreate: false,
    showEdit: false,
    showDelete: false,
    createPromoType: 'transaksi',
    createPromoMinPurchase: '',
    createPromoProductId: '',
    editPromoType: 'transaksi',
    editPromo: { id: '', type: 'transaksi', product_id: '', min_purchase: '', code: '', name: '', description: '', discountPercent: '', validUntil: '', isActive: true },
    deletePromo: { id: '', name: '', code: '' },
    async openEdit(id) {
        try {
            const res = await fetch(`/admin/promos/${id}/edit`);
            if (res.ok) {
                const data = await res.json();
                this.editPromo = {
                    id: data.id,
                    type: data.type || 'transaksi',
                    product_id: data.product_id ?? '',
                    min_purchase: data.min_purchase ?? '',
                    code: data.code,
                    name: data.name,
                    description: data.description,
                    discountPercent: data.discountPercent,
                    validUntil: '',
                    isActive: !!data.isActive,
                };
                this.editPromoType = data.type || 'transaksi';
                // Format validUntilEpochMs to YYYY-MM-DD for date input
                if (data.validUntilEpochMs) {
                    const dateObj = new Date(data.validUntilEpochMs);
                    const year = dateObj.getFullYear();
                    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                    const day = String(dateObj.getDate()).padStart(2, '0');
                    this.editPromo.validUntil = `${year}-${month}-${day}`;
                } else {
                    this.editPromo.validUntil = '';
                }
                this.showEdit = true;
            } else {
                alert('Gagal mengambil data promo.');
            }
        } catch (err) {
            console.error(err);
            alert('Kesalahan jaringan.');
        }
    },
    openDelete(id, name, code) {
        this.deletePromo = { id, name, code };
        this.showDelete = true;
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Konfigurasi Promosi</h3>
            <p class="text-sm text-gray-500">Kelola kupon diskon dan potongan harga transaksi/produk</p>
        </div>
        <button @click="showCreate = true" 
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-red-200 transition hover:bg-red-700 hover:shadow-md active:scale-[0.98]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Promo
        </button>
    </div>

    {{-- Search & Filter --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.promos.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode promo atau nama..." 
                       class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
            </div>
            <div class="w-full sm:w-48">
                <select name="active" onchange="this.form.submit()" 
                        class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 bg-white">
                    <option value="">Semua Status</option>
                    <option value="1" {{ $active === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $active === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800">
                Filter
            </button>
            @if($search || $active !== null)
                <a href="{{ route('admin.promos.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Promos Grid Card --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($promos as $promo)
            <div class="group relative overflow-hidden rounded-2xl bg-white border border-gray-100 p-6 shadow-sm transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5 flex flex-col justify-between">
                {{-- Decorative background curve --}}
                <div class="absolute top-0 right-0 -mt-6 -mr-6 h-20 w-20 rounded-full bg-red-50 transition-transform duration-300 group-hover:scale-150"></div>
                
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center font-mono font-bold text-base text-red-600 bg-red-50 rounded-lg px-2.5 py-1 tracking-wider border border-red-100">
                            {{ $promo->code }}
                        </span>
                        
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $promo->isActive && ($promo->validUntilEpochMs >= now()->timestamp * 1000) ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10' }}">
                            {{ $promo->isActive && ($promo->validUntilEpochMs >= now()->timestamp * 1000) ? 'Aktif' : 'Nonaktif/Expired' }}
                        </span>
                    </div>

                    <h4 class="mt-4 font-bold text-lg text-gray-900">{{ $promo->name }}</h4>
                    <p class="mt-2 text-sm text-gray-500 min-h-[40px]">{{ $promo->description ?? 'Tidak ada deskripsi.' }}</p>
                    <div class="mt-3 flex flex-wrap gap-2 text-xs text-gray-500">
                        <span class="rounded-full bg-gray-100 px-2 py-1">Tipe: {{ $promo->type === 'produk' ? 'Produk' : 'Transaksi' }}</span>
                        @if($promo->type === 'transaksi')
                            <span class="rounded-full bg-gray-100 px-2 py-1">Minimum pembelian: {{ number_format($promo->min_purchase ?? 0, 0, ',', '.') }}</span>
                        @elseif($promo->type === 'produk' && $promo->product)
                            <span class="rounded-full bg-gray-100 px-2 py-1">Produk: {{ $promo->product->name }}</span>
                        @endif
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Potongan Harga</p>
                            <p class="text-2xl font-black text-gray-900">{{ $promo->discountPercent }}%</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Berlaku Hingga</p>
                            <p class="text-sm font-semibold text-gray-800">{{ date('d M Y', $promo->validUntilEpochMs / 1000) }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
                    {{-- Toggle Active Button --}}
                    <form method="POST" action="{{ route('admin.promos.toggle-active', $promo->id) }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                            {{ $promo->isActive ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    
                    {{-- Edit Button --}}
                    <button @click="openEdit({{ $promo->id }})" 
                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50 transition">
                        Edit
                    </button>

                    {{-- Delete Button --}}
                    <button @click="openDelete({{ $promo->id }}, '{{ $promo->name }}', '{{ $promo->code }}')" 
                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 transition">
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white border border-gray-100 p-10 text-center text-gray-400">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <p class="mt-2 text-sm">Tidak ada promo ditemukan.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($promos->hasPages())
        <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
            {{ $promos->links() }}
        </div>
    @endif

    {{-- Create Modal --}}
    <div x-show="showCreate" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" x-transition x-cloak>
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden" @click.away="showCreate = false">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-red-600 text-white">
                <h3 class="font-bold text-lg">Tambah Promo Baru</h3>
                <button @click="showCreate = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.promos.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Kode Promo</label>
                    <input type="text" name="code" required placeholder="Contoh: PROMO10"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm uppercase focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Promo</label>
                    <input type="text" name="name" required placeholder="Contoh: Diskon Kemerdekaan"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi promo..."
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Diskon (%)</label>
                        <input type="number" name="discountPercent" required min="1" max="100" placeholder="10"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Berlaku Hingga</label>
                        <input type="date" name="validUntil" required
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Tipe Promo</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 rounded-2xl border border-gray-200 px-4 py-3 text-sm cursor-pointer transition hover:border-red-500">
                            <input type="radio" name="type" value="transaksi" x-model="createPromoType" class="h-4 w-4 text-red-600 border-gray-300 focus:ring-red-500" checked>
                            <span>Transaksi</span>
                        </label>
                        <label class="flex items-center gap-3 rounded-2xl border border-gray-200 px-4 py-3 text-sm cursor-pointer transition hover:border-red-500">
                            <input type="radio" name="type" value="produk" x-model="createPromoType" class="h-4 w-4 text-red-600 border-gray-300 focus:ring-red-500">
                            <span>Produk</span>
                        </label>
                    </div>
                </div>
                <div x-show="createPromoType === 'transaksi'" x-cloak>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Minimum Pembelian</label>
                    <input type="number" name="min_purchase" min="0" placeholder="0" required x-model="createPromoMinPurchase" x-init="createPromoMinPurchase = 0"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div x-show="createPromoType === 'produk'" x-cloak>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Pilih Produk</label>
                    <select name="product_id" x-model="createPromoProductId"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                        <option value="">Pilih produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="isActive" id="isActiveCreate" checked value="1"
                           class="rounded text-red-600 focus:ring-red-500 h-4 w-4 border-gray-300">
                    <label for="isActiveCreate" class="text-sm font-medium text-gray-700">Promo langsung aktif</label>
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
                <h3 class="font-bold text-lg">Edit Promo</h3>
                <button @click="showEdit = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="`/admin/promos/${editPromo.id}`" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Kode Promo</label>
                    <input type="text" name="code" required x-model="editPromo.code"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm uppercase focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Nama Promo</label>
                    <input type="text" name="name" required x-model="editPromo.name"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="2" x-model="editPromo.description"
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Diskon (%)</label>
                        <input type="number" name="discountPercent" required min="1" max="100" x-model="editPromo.discountPercent"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Berlaku Hingga</label>
                        <input type="date" name="validUntil" required x-model="editPromo.validUntil"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Tipe Promo</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 rounded-2xl border border-gray-200 px-4 py-3 text-sm cursor-pointer transition hover:border-red-500">
                            <input type="radio" name="type" value="transaksi" x-model="editPromoType" class="h-4 w-4 text-red-600 border-gray-300 focus:ring-red-500">
                            <span>Transaksi</span>
                        </label>
                        <label class="flex items-center gap-3 rounded-2xl border border-gray-200 px-4 py-3 text-sm cursor-pointer transition hover:border-red-500">
                            <input type="radio" name="type" value="produk" x-model="editPromoType" class="h-4 w-4 text-red-600 border-gray-300 focus:ring-red-500">
                            <span>Produk</span>
                        </label>
                    </div>
                </div>
                <div x-show="editPromoType === 'transaksi'" x-cloak>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Minimum Pembelian</label>
                    <input type="number" name="min_purchase" min="0" x-model="editPromo.min_purchase"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                </div>
                <div x-show="editPromoType === 'produk'" x-cloak>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">Pilih Produk</label>
                    <select name="product_id" x-model="editPromo.product_id"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                        <option value="">Pilih produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="isActive" id="isActiveEdit" value="1" x-model="editPromo.isActive"
                           class="rounded text-red-600 focus:ring-red-500 h-4 w-4 border-gray-300">
                    <label for="isActiveEdit" class="text-sm font-medium text-gray-700">Promo Aktif</label>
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
                <h3 class="font-bold text-lg">Hapus Promo</h3>
                <button @click="showDelete = false" class="rounded-lg p-1 text-white hover:bg-white/10 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" :action="`/admin/promos/${deletePromo.id}`" class="p-6 space-y-4">
                @csrf
                @method('DELETE')
                <div class="text-center py-2">
                    <svg class="mx-auto h-16 w-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="mt-4 text-base font-semibold text-gray-900">Apakah Anda yakin ingin menghapus?</p>
                    <p class="mt-2 text-sm text-gray-500">Promo <span class="font-semibold text-red-600" x-text="`${deletePromo.name} (${deletePromo.code})`"></span> akan dihapus secara permanen dari sistem.</p>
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
