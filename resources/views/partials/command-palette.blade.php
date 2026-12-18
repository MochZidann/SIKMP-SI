{{-- SIKMP Global Command Palette & Instant Quick Actions (Ctrl + K) --}}
@php
    $role = session('auth_user.role') ?? '';
    $today = date('Y-m-d');
    
    // PDF/Report URL based on user role (never point to a route forbidden for the current role)
    $reportPdfUrl = match($role) {
        'KASIR' => route('kasir.reports.export.pdf', ['date_from' => $today, 'date_to' => $today]),
        'OWNER_PENGAWAS' => route('owner.sales-report.export.pdf', ['date_from' => $today, 'date_to' => $today]),
        'ADMIN_SISTEM' => route('admin.audit-logs.export.pdf'),
        'ADMIN_GUDANG' => route('gudang.reports.export.excel'),
        default => '',
    };
    $reportActionTitle = match($role) {
        'ADMIN_SISTEM' => 'Unduh Catatan Aktivitas (PDF)',
        'ADMIN_GUDANG' => 'Unduh Laporan Mutasi Stok (Excel)',
        default => 'Unduh Laporan Hari Ini (PDF)',
    };
@endphp

<div x-data="commandPalette()"
     @keydown.window="handleGlobalKeydown($event)"
     @open-command-palette.window="open()"
     @open-shortcuts-help.window="showHelp = true"
     class="relative z-50">

    {{-- Backdrop --}}
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs transition-opacity"
         @click="close()"
         x-cloak></div>

    {{-- Palette Modal Dialog --}}
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="fixed inset-0 z-50 flex items-start justify-center p-4 sm:pt-20 pointer-events-none"
         x-cloak>

        <div class="pointer-events-auto w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 divide-y divide-gray-100 flex flex-col max-h-[80vh]"
             @click.outside="close()">

            {{-- Search Bar Input --}}
            <div class="relative flex items-center px-4 py-3">
                <svg class="h-5 w-5 text-gray-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       x-ref="paletteInput"
                       x-model="searchQuery"
                       @keydown.down.prevent="navigateDown()"
                       @keydown.up.prevent="navigateUp()"
                       @keydown.enter.prevent="executeSelected()"
                       @keydown.escape.prevent="close()"
                       placeholder="Ketik aksi, menu, atau pintasan (misal: 'laporan', 'pos', 'pdf', 'stok')..."
                       class="w-full border-0 bg-transparent p-0 text-sm font-medium text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0">
                
                <button @click="close()" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition text-xs font-mono">
                    ESC
                </button>
            </div>

            {{-- Quick Filter Tags --}}
            <div class="flex items-center gap-1.5 px-4 py-2 bg-gray-50/80 text-[11px] text-gray-500 overflow-x-auto">
                <span class="font-semibold text-gray-400 uppercase tracking-wider shrink-0 text-[10px]">Filter:</span>
                <button type="button" @click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-white font-semibold text-blue-600 shadow-xs' : 'hover:bg-white/60'" class="px-2 py-0.5 rounded-md transition">Semua</button>
                <button type="button" @click="activeFilter = 'action'" :class="activeFilter === 'action' ? 'bg-white font-semibold text-blue-600 shadow-xs' : 'hover:bg-white/60'" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md transition">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Aksi Cepat</span>
                </button>
                <button type="button" @click="activeFilter = 'menu'" :class="activeFilter === 'menu' ? 'bg-white font-semibold text-blue-600 shadow-xs' : 'hover:bg-white/60'" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md transition">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Menu</span>
                </button>
            </div>

            {{-- Results List --}}
            <div class="flex-1 overflow-y-auto p-2 space-y-1 max-h-[380px]">
                <template x-for="(item, index) in filteredItems" :key="item.id">
                    <div @click="executeItem(item)"
                         @mouseenter="selectedIndex = index"
                         :class="{ 'bg-blue-50/80 text-blue-900': selectedIndex === index, 'text-gray-700 hover:bg-gray-50': selectedIndex !== index }"
                         class="flex items-center justify-between rounded-xl px-3 py-2.5 text-xs font-medium cursor-pointer transition select-none">
                        
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg shrink-0 shadow-2xs"
                                 :class="item.bgClass || 'bg-gray-100 text-gray-600'">
                                <span x-html="item.icon"></span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm" x-text="item.title"></p>
                                <p class="text-[11px] text-gray-500" x-text="item.subtitle"></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <template x-if="item.badge">
                                <span class="rounded-md bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-600" x-text="item.badge"></span>
                            </template>
                            <template x-if="item.shortcut">
                                <kbd class="rounded bg-white border border-gray-200 px-1.5 py-0.5 text-[10px] font-mono text-gray-500 shadow-2xs" x-text="item.shortcut"></kbd>
                            </template>
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </template>

                <div x-show="filteredItems.length === 0" class="py-12 text-center text-gray-400">
                    <svg class="mx-auto h-8 w-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xs">Tidak ada aksi atau menu yang cocok dengan kata kunci.</p>
                </div>
            </div>

            {{-- Footer Toolbar with Keyboard Hints --}}
            <div class="flex items-center justify-between px-4 py-2 bg-gray-50/60 text-[11px] text-gray-400 border-t border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1"><kbd class="rounded bg-white border border-gray-200 px-1 py-0.5 text-[9px] font-mono">↑</kbd><kbd class="rounded bg-white border border-gray-200 px-1 py-0.5 text-[9px] font-mono">↓</kbd> Navigasi</span>
                    <span class="inline-flex items-center gap-1"><kbd class="rounded bg-white border border-gray-200 px-1.5 py-0.5 text-[9px] font-mono">↵</kbd> Jalankan</span>
                </div>
                <div>
                    <button type="button" @click="showHelp = true; isOpen = false" class="hover:text-blue-600 transition flex items-center gap-1">
                        <kbd class="rounded bg-white border border-gray-200 px-1.5 py-0.5 text-[9px] font-mono font-bold">?</kbd>
                        <span>Daftar Shortcut</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Keyboard Shortcuts Cheatsheet Modal --}}
    <div x-show="showHelp"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
         @click.outside="showHelp = false"
         @keydown.escape.window="showHelp = false"
         x-cloak>

        <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl p-6 overflow-hidden">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                <div class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-600 font-bold">
                        ⌘
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Pintasan Keyboard SIKMP</h3>
                        <p class="text-xs text-gray-400">Gunakan kombinasi tombol untuk operasi instan tanpa mouse</p>
                    </div>
                </div>
                <button @click="showHelp = false" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 transition">✕</button>
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <p class="font-bold text-gray-400 uppercase tracking-wider text-[10px] mb-2">Global (Di Semua Halaman)</p>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Buka Command Palette / Aksi Cepat</span>
                            <kbd class="rounded bg-gray-100 border border-gray-200 px-2 py-0.5 font-mono text-[11px] font-semibold">Ctrl + K</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Unduh Laporan Hari Ini Langsung (PDF)</span>
                            <kbd class="rounded bg-gray-100 border border-gray-200 px-2 py-0.5 font-mono text-[11px] font-semibold">Alt + R</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Buka Kasir POS di Jendela Baru (Dual Window)</span>
                            <kbd class="rounded bg-gray-100 border border-gray-200 px-2 py-0.5 font-mono text-[11px] font-semibold">Alt + N</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Tampilkan Bantuan Pintasan Ini</span>
                            <kbd class="rounded bg-gray-100 border border-gray-200 px-2 py-0.5 font-mono text-[11px] font-semibold">? atau F1</kbd>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="font-bold text-gray-400 uppercase tracking-wider text-[10px] mb-2">Khusus Halaman Kasir (POS)</p>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Fokus Pencarian Produk / Scan Barcode</span>
                            <kbd class="rounded bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 font-mono text-[11px] font-semibold">F2</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Tambah Produk Kilat (Saat Kasus Tak Terdaftar)</span>
                            <kbd class="rounded bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 font-mono text-[11px] font-semibold">Alt + C</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Registrasi Member Kilat On-the-spot</span>
                            <kbd class="rounded bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 font-mono text-[11px] font-semibold">Alt + M</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Buka Modal Bayar / Selesaikan Transaksi</span>
                            <kbd class="rounded bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 font-mono text-[11px] font-semibold">F4</kbd>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <span class="text-gray-700">Reset / Kosongkan Keranjang</span>
                            <kbd class="rounded bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 font-mono text-[11px] font-semibold">F8</kbd>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showHelp = false" class="rounded-xl bg-gray-900 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Capture phase global shortcut listener to prevent browser default Ctrl+K interception
window.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
        e.preventDefault();
        e.stopPropagation();
        window.dispatchEvent(new CustomEvent('open-command-palette'));
    }
}, true);

function commandPalette() {
    const userRole = @json($role);
    const reportPdfUrl = @json($reportPdfUrl);
    
    // Master Registry of Actions & Menus
    const items = [
        // ── Aksi Instan ──
        {
            id: 'action-pdf-report',
            type: 'action',
            title: @json($reportActionTitle),
            subtitle: 'Otomatis buat dan unduh laporan sesuai hak akses akun ini',
            badge: 'Unduh Cepat',
            shortcut: 'Alt+R',
            roles: ['KASIR', 'OWNER_PENGAWAS', 'ADMIN_SISTEM', 'ADMIN_GUDANG'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            action: () => { if (reportPdfUrl) window.location.href = reportPdfUrl; }
        },
        {
            id: 'action-new-pos-window',
            type: 'action',
            title: 'Buka Kasir di Layar Baru',
            subtitle: 'Buka antarmuka kasir di jendela terpisah (Dual Screen)',
            badge: 'Layar Baru',
            shortcut: 'Alt+N',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>',
            action: () => { window.open(@json(route("kasir.pos")), 'SIKMP_POS_' + Date.now(), 'width=1280,height=850,menubar=no,toolbar=no'); }
        },
        {
            id: 'action-show-shortcuts',
            type: 'action',
            title: 'Lihat Semua Pintasan Keyboard',
            subtitle: 'Daftar lengkap tombol cepat sistem (F1, F2, F4, Alt+C, dll)',
            badge: 'Bantuan',
            shortcut: '?',
            bgClass: 'bg-amber-50 text-amber-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            action: function() { this.showHelp = true; }
        },

        // ── Navigasi Kasir (Hanya KASIR) ──
        {
            id: 'nav-kasir-dashboard',
            type: 'menu',
            title: 'Beranda Kasir',
            subtitle: 'Ringkasan jualan hari ini dan pintasan cepat',
            badge: 'Kasir',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            action: () => { window.location.href = '{{ route("kasir.dashboard") }}'; }
        },
        {
            id: 'nav-kasir-pos',
            type: 'menu',
            title: 'Kasir / Jualan (POS)',
            subtitle: 'Layani pembeli, scan barcode, keranjang & cetak struk',
            badge: 'Kasir',
            shortcut: 'F2',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>',
            action: () => { window.location.href = '{{ route("kasir.pos") }}'; }
        },
        {
            id: 'nav-kasir-catalog',
            type: 'menu',
            title: 'Daftar Barang (Kasir)',
            subtitle: 'Cek harga jual dan sisa stok barang',
            badge: 'Kasir',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
            action: () => { window.location.href = '{{ route("kasir.products") }}'; }
        },
        {
            id: 'nav-kasir-reports',
            type: 'menu',
            title: 'Laporan Jualan Kasir',
            subtitle: 'Catatan omset harian dan riwayat struk transaksi',
            badge: 'Kasir',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
            action: () => { window.location.href = '{{ route("kasir.reports") }}'; }
        },
        {
            id: 'nav-kasir-retur',
            type: 'menu',
            title: 'Retur Barang',
            subtitle: 'Pengembalian barang rusak atau tukar barang pembeli',
            badge: 'Kasir',
            roles: ['KASIR'],
            bgClass: 'bg-blue-50 text-blue-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>',
            action: () => { window.location.href = '{{ route("kasir.retur-barang.index") }}'; }
        },

        // ── Navigasi Gudang (Hanya ADMIN_GUDANG) ──
        {
            id: 'nav-gudang-dashboard',
            type: 'menu',
            title: 'Beranda Gudang',
            subtitle: 'Ringkasan stok & ketersediaan barang gudang',
            badge: 'Gudang',
            roles: ['ADMIN_GUDANG'],
            bgClass: 'bg-purple-50 text-purple-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            action: () => { window.location.href = '{{ route("gudang.dashboard") }}'; }
        },
        {
            id: 'nav-gudang-products',
            type: 'menu',
            title: 'Daftar Barang Gudang',
            subtitle: 'Tambah barang, ubah harga jual/beli dan barcode',
            badge: 'Gudang',
            roles: ['ADMIN_GUDANG'],
            bgClass: 'bg-purple-50 text-purple-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
            action: () => { window.location.href = '{{ route("gudang.products.index") }}'; }
        },
        {
            id: 'nav-gudang-stock',
            type: 'menu',
            title: 'Stok Masuk & Opname',
            subtitle: 'Tambah stok kiriman dan cek stok fisik barang',
            badge: 'Gudang',
            roles: ['ADMIN_GUDANG'],
            bgClass: 'bg-purple-50 text-purple-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>',
            action: () => { window.location.href = '{{ route("gudang.stock") }}'; }
        },
        {
            id: 'nav-gudang-categories',
            type: 'menu',
            title: 'Kategori Barang',
            subtitle: 'Kelompok jenis barang (sembako, minuman, dll)',
            badge: 'Gudang',
            roles: ['ADMIN_GUDANG'],
            bgClass: 'bg-purple-50 text-purple-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>',
            action: () => { window.location.href = '{{ route("gudang.categories.index") }}'; }
        },
        {
            id: 'nav-gudang-reports',
            type: 'menu',
            title: 'Riwayat Keluar Masuk Stok',
            subtitle: 'Catatan mutasi stok masuk, keluar dan penyesuaian',
            badge: 'Gudang',
            roles: ['ADMIN_GUDANG'],
            bgClass: 'bg-purple-50 text-purple-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            action: () => { window.location.href = '{{ route("gudang.reports") }}'; }
        },

        // ── Navigasi Owner (Hanya OWNER_PENGAWAS) ──
        {
            id: 'nav-owner-dashboard',
            type: 'menu',
            title: 'Beranda Pemilik',
            subtitle: 'Ringkasan usaha, omset dan estimasi SHU tahunan',
            badge: 'Pemilik',
            roles: ['OWNER_PENGAWAS'],
            bgClass: 'bg-emerald-50 text-emerald-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>',
            action: () => { window.location.href = '{{ route("owner.dashboard") }}'; }
        },
        {
            id: 'nav-owner-sales',
            type: 'menu',
            title: 'Laporan Jualan & Laba',
            subtitle: 'Omset, modal dan keuntungan per kategori',
            badge: 'Pemilik',
            roles: ['OWNER_PENGAWAS'],
            bgClass: 'bg-emerald-50 text-emerald-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            action: () => { window.location.href = '{{ route("owner.sales-report") }}'; }
        },
        {
            id: 'nav-owner-stock',
            type: 'menu',
            title: 'Laporan Nilai Stok',
            subtitle: 'Nilai modal barang dan peringatan kadaluarsa',
            badge: 'Pemilik',
            roles: ['OWNER_PENGAWAS'],
            bgClass: 'bg-emerald-50 text-emerald-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            action: () => { window.location.href = '{{ route("owner.stock-report") }}'; }
        },
        {
            id: 'nav-owner-health',
            type: 'menu',
            title: 'Barang Laris & Macet',
            subtitle: 'Pantau barang yang cepat habis dan lambat laku',
            badge: 'Pemilik',
            roles: ['OWNER_PENGAWAS'],
            bgClass: 'bg-emerald-50 text-emerald-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
            action: () => { window.location.href = '{{ route("owner.inventory-health") }}'; }
        },

        // ── Navigasi Admin Sistem (Hanya ADMIN_SISTEM) ──
        {
            id: 'nav-admin-dashboard',
            type: 'menu',
            title: 'Beranda Admin',
            subtitle: 'Ringkasan sistem koperasi dan aktivitas terbaru',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            action: () => { window.location.href = '{{ route("admin.dashboard") }}'; }
        },
        {
            id: 'nav-admin-users',
            type: 'menu',
            title: 'Manajemen Pengguna & Staf',
            subtitle: 'Kelola akun kasir, gudang, owner, hak akses dan reset password',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            action: () => { window.location.href = '{{ route("admin.users.index") }}'; }
        },
        {
            id: 'nav-admin-members',
            type: 'menu',
            title: 'Daftar Anggota Koperasi',
            subtitle: 'Data anggota desa, status aktif dan ekspor laporan',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>',
            action: () => { window.location.href = '{{ route("admin.members.index") }}'; }
        },
        {
            id: 'nav-admin-promos',
            type: 'menu',
            title: 'Diskon & Kupon Belanja',
            subtitle: 'Atur potongan harga transaksi dan masa aktif kupon',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>',
            action: () => { window.location.href = '{{ route("admin.promos.index") }}'; }
        },
        {
            id: 'nav-admin-profile',
            type: 'menu',
            title: 'Profil Koperasi & Pengaturan QRIS',
            subtitle: 'Pengaturan nama koperasi, alamat, nomor telepon dan upload QRIS',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>',
            action: () => { window.location.href = '{{ route("admin.profile") }}'; }
        },
        {
            id: 'nav-admin-audit',
            type: 'menu',
            title: 'Log Audit Keamanan Sistem',
            subtitle: 'Rekam jejak setiap aktivitas staf, login, perubahan harga dan stok',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>',
            action: () => { window.location.href = '{{ route("admin.audit-logs") }}'; }
        },
        {
            id: 'nav-admin-database',
            type: 'menu',
            title: 'Pemeliharaan & Backup Database',
            subtitle: 'Ekspor dump SQL dan impor cadangan basis data sistem',
            badge: 'Admin',
            roles: ['ADMIN_SISTEM'],
            bgClass: 'bg-red-50 text-red-600',
            icon: '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>',
            action: () => { window.location.href = '{{ route("admin.database") }}'; }
        }
    ];

    return {
        isOpen: false,
        showHelp: false,
        searchQuery: '',
        activeFilter: 'all',
        selectedIndex: 0,
        items: items,

        open() {
            this.isOpen = true;
            this.searchQuery = '';
            this.selectedIndex = 0;
            this.$nextTick(() => {
                if (this.$refs.paletteInput) {
                    this.$refs.paletteInput.focus();
                }
            });
        },

        close() {
            this.isOpen = false;
        },

        toggle() {
            if (this.isOpen) {
                this.close();
            } else {
                this.open();
            }
        },

        handleGlobalKeydown(e) {
            // Ctrl + K or Cmd + K -> Command Palette
            if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
                e.preventDefault();
                this.toggle();
                return;
            }

            // Alt + R -> Instant download report for current role
            if (e.altKey && (e.key === 'r' || e.key === 'R')) {
                e.preventDefault();
                if (reportPdfUrl) {
                    window.location.href = reportPdfUrl;
                }
                return;
            }

            // Alt + N -> Open POS in new window (only for KASIR)
            if (e.altKey && (e.key === 'n' || e.key === 'N')) {
                e.preventDefault();
                if (userRole === 'KASIR') {
                    window.open(@json(route("kasir.pos")), 'SIKMP_POS_' + Date.now(), 'width=1280,height=850,menubar=no,toolbar=no');
                } else {
                    window.open(window.location.href, '_blank');
                }
                return;
            }

            // '?' key when not inside an input field -> Show help
            const targetTag = e.target.tagName.toLowerCase();
            const isInput = targetTag === 'input' || targetTag === 'textarea' || targetTag === 'select' || e.target.isContentEditable;
            if (!isInput && (e.key === '?' || e.key === 'F1')) {
                e.preventDefault();
                this.showHelp = !this.showHelp;
                return;
            }
        },

        get filteredItems() {
            let list = this.items.filter(item => {
                // Filter by role if specified
                if (item.roles && !item.roles.includes(userRole)) {
                    return false;
                }
                // Filter by type tag
                if (this.activeFilter !== 'all' && item.type !== this.activeFilter) {
                    return false;
                }
                // Search query
                if (!this.searchQuery.trim()) {
                    return true;
                }
                const q = this.searchQuery.toLowerCase();
                const matchTitle = item.title.toLowerCase().includes(q);
                const matchSubtitle = (item.subtitle || '').toLowerCase().includes(q);
                const matchBadge = (item.badge || '').toLowerCase().includes(q);
                const matchShortcut = (item.shortcut || '').toLowerCase().includes(q);
                return matchTitle || matchSubtitle || matchBadge || matchShortcut;
            });

            if (this.selectedIndex >= list.length) {
                this.selectedIndex = 0;
            }
            return list;
        },

        navigateDown() {
            if (this.selectedIndex < this.filteredItems.length - 1) {
                this.selectedIndex++;
            } else {
                this.selectedIndex = 0;
            }
        },

        navigateUp() {
            if (this.selectedIndex > 0) {
                this.selectedIndex--;
            } else {
                this.selectedIndex = Math.max(0, this.filteredItems.length - 1);
            }
        },

        executeSelected() {
            const item = this.filteredItems[this.selectedIndex];
            if (item) {
                this.executeItem(item);
            }
        },

        executeItem(item) {
            this.close();
            if (typeof item.action === 'function') {
                item.action.call(this);
            }
        }
    };
}
</script>
