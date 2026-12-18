{{-- Panduan Singkat Ramah Orang Awam & Orang Tua --}}
@php
    $guideRole = session('auth_user.role') ?? 'KASIR';
@endphp

<div x-data="{ openGuide: false }"
     @open-user-guide.window="openGuide = true"
     class="relative z-50">

    {{-- Backdrop --}}
    <div x-show="openGuide"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs"
         @click="openGuide = false"
         x-cloak></div>

    {{-- Modal --}}
    <div x-show="openGuide"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none"
         x-cloak>

        <div class="pointer-events-auto w-full max-w-xl rounded-2xl bg-white shadow-2xl border border-gray-200 overflow-hidden"
             @click.outside="openGuide = false"
             @keydown.escape.window="openGuide = false">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 bg-blue-50 border-b border-blue-100">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-lg">
                        ?
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Panduan Singkat Penggunaan</h3>
                        <p class="text-xs text-gray-600">Langkah mudah memakai aplikasi tanpa bingung</p>
                    </div>
                </div>
                <button type="button" @click="openGuide = false" class="rounded-lg p-2 text-gray-500 hover:bg-white hover:text-gray-800 transition text-sm font-bold">
                    ✕ Tutup
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-sm text-gray-700 leading-relaxed">
                @if($guideRole === 'KASIR')
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-3">
                        <p class="font-bold text-base text-gray-900">Cara Melayani Pembeli (Kasir / Jualan):</p>
                        <ol class="list-decimal pl-5 space-y-2">
                            <li>Buka menu <b>Kasir / Jualan</b> di sebelah kiri.</li>
                            <li>Klik gambar barang yang dibeli pembeli (atau ketik nama barang di kotak pencarian atas).</li>
                            <li>Barang otomatis masuk ke <b>Keranjang</b> di sebelah kanan. Klik <b>+</b> atau <b>-</b> untuk ubah jumlah.</li>
                            <li>Klik tombol biru besar <b>BAYAR</b>, masukkan uang dari pembeli (atau pilih <b>QRIS</b>), lalu selesai!</li>
                        </ol>
                    </div>
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 space-y-2">
                        <p class="font-bold text-gray-900">Tips Cepat:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Kalau ada barang baru yang belum ada di daftar, klik tombol <b>+ Barang Baru</b> di atas daftar barang.</li>
                            <li>Kalau pembeli kembalikan barang rusak/tukar, buka menu <b>Retur Barang</b> di sebelah kiri.</li>
                            <li>Klik <b>Teks Besar</b> di kanan atas jika tulisan dirasa kurang besar.</li>
                        </ul>
                    </div>
                @elseif($guideRole === 'ADMIN_GUDANG')
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-3">
                        <p class="font-bold text-base text-gray-900">Cara Mengelola Barang & Stok Gudang:</p>
                        <ol class="list-decimal pl-5 space-y-2">
                            <li>Buka menu <b>Daftar Barang</b> untuk menambah barang baru, mengubah harga, atau melihat sisa stok.</li>
                            <li>Buka menu <b>Stok Masuk & Opname</b> saat ada kiriman barang baru dari pemasok atau saat menghitung stok fisik.</li>
                            <li>Buka menu <b>Riwayat Keluar Masuk</b> untuk melihat catatan kapan stok bertambah atau berkurang.</li>
                        </ol>
                    </div>
                @elseif($guideRole === 'OWNER_PENGAWAS')
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-3">
                        <p class="font-bold text-base text-gray-900">Cara Memantau Usaha Koperasi:</p>
                        <ol class="list-decimal pl-5 space-y-2">
                            <li><b>Beranda Pemilik</b> menampilkan omset hari ini dan perbandingan dengan hari kemarin.</li>
                            <li>Buka <b>Laporan Jualan & Laba</b> untuk melihat total penjualan, modal, dan keuntungan bersih.</li>
                            <li>Buka <b>Barang Laris & Macet</b> untuk mengetahui barang mana yang paling cepat habis dan mana yang menumpuk.</li>
                            <li>Gunakan tombol <b>Unduh Laporan</b> untuk menyimpan laporan dalam format PDF atau Excel.</li>
                        </ol>
                    </div>
                @else
                    <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-3">
                        <p class="font-bold text-base text-gray-900">Panduan Admin Sistem:</p>
                        <ol class="list-decimal pl-5 space-y-2">
                            <li><b>Kelola Akun Staf</b>: Buat akun login untuk Kasir, Gudang, dan Pemilik, atau reset password jika ada yang lupa.</li>
                            <li><b>Daftar Anggota</b>: Catat dan kelola data anggota koperasi.</li>
                            <li><b>Profil Koperasi</b>: Ubah nama koperasi, alamat struk, dan gambar QRIS pembayaran.</li>
                            <li><b>Cadangan Data</b>: Simpan salinan database secara berkala agar data tetap aman.</li>
                        </ol>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" @click="openGuide = false"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>
