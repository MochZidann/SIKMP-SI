# SPESIFIKASI KEBUTUHAN FUNGSIONAL DAN NONFUNGSIONAL — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih Desa Jajar  
**Dokumen:** Spesifikasi Kebutuhan Perangkat Lunak (Software Requirements Specification)  
**Standar Acuan:** ISO/IEC/IEEE 29148:2018  
**Status Dokumen:** Baseline Final — Audited & Labeled  
**Versi:** 2.0  
**Tanggal Rilis:** 20 November 2026  

---

## 1. STRUKTUR DAN KLASIFIKASI KEBUTUHAN

Setiap Kebutuhan Fungsional (FR) diklasifikasikan ke dalam kategori prioritas:
- **`Mandatory (P0)`**: Kebutuhan wajib operasional harian kasir, inventaris gudang, keamanan sistem, dan sinkronisasi data terpusat.
- **`Important (P1)`**: Kebutuhan manajemen, pelaporan keuangan, analitik, dan audit sistem.
- **`Future (P2)`**: Kebutuhan automasi integrasi pihak ketiga (Payment Gateway API otomatis dan notifikasi pesan).

---

## 2. DAFTAR KEBUTUHAN FUNGSIONAL (FR)

### 2.1 Domain Autentikasi dan Manajemen Sesi (FR-AUTH)

#### FR-AUTH-001: Autentikasi Pengguna Multi-Peran (Login)
- **ID Kebutuhan:** FR-AUTH-001
- **Nama Kebutuhan:** Autentikasi Pengguna Multi-Peran
- **Deskripsi:** Sistem harus memverifikasi kredensial pengguna (username dan kata sandi ter-hash Bcrypt) dan memberikan sesi otorisasi aktif sesuai salah satu dari 4 peran operasional: `ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, atau `OWNER_PENGAWAS`.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** Semua Aktor
- **Prasyarat:** Pengguna telah terdaftar dengan status akun `isActive = 1`.
- **Hasil yang Diharapkan:** Pengguna masuk ke antarmuka dashboard sesuai hak akses perannya.
- **Aturan Bisnis:** RB-ACT-01, RB-ACT-06
- **Use Case Terkait:** UC-01 (Melakukan Login)
- **Entitas Terdampak:** `users`
- **Kriteria Penerimaan:** Upaya login dengan kredensial tidak valid ditolak dengan pesan kesalahan umum tanpa membocorkan eksistensi username; akses rute di luar peran dialihkan dengan kode HTTP 403 Forbidden.
- **Skenario Pengujian:** TC-AUTH-01
- **Status Validasi:** `VALID`

#### FR-AUTH-002: Terminasi Sesi Pengguna (Logout)
- **ID Kebutuhan:** FR-AUTH-002
- **Nama Kebutuhan:** Terminasi Sesi Pengguna
- **Deskripsi:** Sistem harus menghapus data sesi autentikasi pengguna secara permanen dan mengarahkan kembali ke halaman login.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** Medium
- **Aktor:** Semua Aktor
- **Prasyarat:** Pengguna sedang dalam kondisi terautentikasi (login).
- **Hasil yang Diharapkan:** Sesi terhapus; navigasi kembali ke rute internal dialihkan ke `/login`.
- **Aturan Bisnis:** RB-ACT-01
- **Use Case Terkait:** UC-02 (Melakukan Logout)
- **Entitas Terdampak:** `sessions`, `users`
- **Kriteria Penerimaan:** Tombol back browser tidak dapat memunculkan kembali halaman terproteksi setelah logout.
- **Skenario Pengujian:** TC-AUTH-02
- **Status Validasi:** `VALID`

#### FR-AUTH-003: Penggantian Kata Sandi Wajib (Force Reset Password)
- **ID Kebutuhan:** FR-AUTH-003
- **Nama Kebutuhan:** Penggantian Kata Sandi Pertama Kali
- **Deskripsi:** Sistem harus memaksa pengguna yang memiliki bendera `needsPasswordReset = 1` untuk mengganti kata sandi default sebelum dapat mengakses modul kerja operasional.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** Pengguna Baru
- **Prasyarat:** Pengguna login dengan status akun memerlukan reset sandi.
- **Hasil yang Diharapkan:** Sandi baru tersimpan dalam format Bcrypt dan `needsPasswordReset` bernilai 0.
- **Aturan Bisnis:** RB-ACT-07
- **Use Case Terkait:** UC-01 (Melakukan Login)
- **Entitas Terdampak:** `users`
- **Skenario Pengujian:** TC-AUTH-03
- **Status Validasi:** `VALID`

---

### 2.2 Domain Pengelolaan Master Data Produk & Gudang (FR-INV)

#### FR-INV-001: Manajemen Master Data Produk
- **ID Kebutuhan:** FR-INV-001
- **Nama Kebutuhan:** CRUD Master Data Produk
- **Deskripsi:** Sistem harus menyediakan fitur pembuatan, pembacaan, pembaruan, dan penonaktifan produk yang mencakup barcode, nama barang, kategori, harga jual, harga beli, stok fisik, batas stok minimum, tanggal kedaluwarsa, dan gambar produk.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_GUDANG`, `ADMIN_SISTEM`
- **Prasyarat:** Admin telah terautentikasi.
- **Hasil yang Diharapkan:** Data produk tersimpan di database MySQL sentral dan siap disinkronkan ke gawai kasir.
- **Aturan Bisnis:** RB-INV-01, RB-INV-02
- **Use Case Terkait:** UC-03 (Mengelola Data Produk)
- **Entitas Terdampak:** `products`, `categories`
- **Skenario Pengujian:** TC-INV-01
- **Status Validasi:** `VALID`

#### FR-INV-002: Pencarian Cepat Produk Berbasis Barcode
- **ID Kebutuhan:** FR-INV-002
- **Nama Kebutuhan:** Pencarian Barcode Produk
- **Deskripsi:** Sistem harus menyediakan endpoint dan antarmuka untuk mencari produk secara instan berdasarkan nomor barcode fisik (`/gudang/products/barcode/{barcode}`).
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `KASIR`, `ADMIN_GUDANG`
- **Hasil yang Diharapkan:** Menampilkan detail nama barang, harga, dan sisa stok dalam waktu < 200 milidetik.
- **Aturan Bisnis:** RB-INV-01
- **Use Case Terkait:** UC-04 (Transaksi Kasir POS)
- **Entitas Terdampak:** `products`
- **Skenario Pengujian:** TC-INV-02
- **Status Validasi:** `VALID`

#### FR-INV-003: Pencatatan Barang Masuk (Stock In)
- **ID Kebutuhan:** FR-INV-003
- **Nama Kebutuhan:** Penambahan Stok Masuk dari Supplier
- **Deskripsi:** Sistem harus mencatat kuantitas barang masuk, menambah angka total stok produk, dan menyisipkan rekaman riwayat mutasi stok bertipe `IN`.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_GUDANG`
- **Hasil yang Diharapkan:** Stok produk bertambah secara transaksional diiringi catatan mutasi stok baru.
- **Aturan Bisnis:** RB-INV-03, RB-INV-04
- **Use Case Terkait:** UC-05 (Mengelola Mutasi Stok)
- **Entitas Terdampak:** `products`, `stock_movements`, `audit_logs`
- **Skenario Pengujian:** TC-INV-03
- **Status Validasi:** `VALID`

#### FR-INV-004: Penyesuaian Stok Opname (Stock Adjustment)
- **ID Kebutuhan:** FR-INV-004
- **Nama Kebutuhan:** Penyesuaian Selisih Fisik Stok
- **Deskripsi:** Sistem harus memungkinkan penyesuaian stok fisik (positif atau negatif) dengan kewajiban mencantumkan alasan penyesuaian (misal: barang rusak/hilang).
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_GUDANG`
- **Hasil yang Diharapkan:** Stok diperbarui dan dicatat dalam tabel `stock_movements` bertipe `ADJUSTMENT`.
- **Aturan Bisnis:** RB-INV-03, RB-INV-04
- **Use Case Terkait:** UC-05 (Mengelola Mutasi Stok)
- **Entitas Terdampak:** `products`, `stock_movements`, `audit_logs`
- **Skenario Pengujian:** TC-INV-04
- **Status Validasi:** `VALID`

#### FR-INV-005: Peringatan Dini Stok Menipis & Kedaluwarsa (Alerts)
- **ID Kebutuhan:** FR-INV-005
- **Nama Kebutuhan:** Notifikasi Visual Stok Menipis & Expired
- **Deskripsi:** Sistem harus menampilkan peringatan pada dashboard manajerial jika stok produk $\le$ `minimumStock` atau jika `expiredDateEpochMs` mendekati tanggal hari ini.
- **Sumber:** `Important (P1)`
- **Prioritas:** Medium
- **Aktor:** `ADMIN_GUDANG`, `OWNER_PENGAWAS`
- **Hasil yang Diharapkan:** Daftar barang kritis ditampilkan pada tabel ringkasan dashboard.
- **Aturan Bisnis:** RB-INV-05, RB-INV-06
- **Use Case Terkait:** UC-06 (Memonitor Persediaan Kritis)
- **Entitas Terdampak:** `products`
- **Skenario Pengujian:** TC-INV-05
- **Status Validasi:** `VALID`

---

### 2.3 Domain Transaksi Penjualan Kasir (FR-POS)

#### FR-POS-001: Kalkulasi Keranjang Belanja & Diskon Otomatis
- **ID Kebutuhan:** FR-POS-001
- **Nama Kebutuhan:** Perhitungan Transaksi POS Kasir
- **Deskripsi:** Sistem harus menghitung subtotal belanja, memotong diskon kupon promo aktif, memotong diskon keanggotaan koperasi, menambahkan pajak PPN, dan menghasilkan total belanja bersih secara instan.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `KASIR`
- **Hasil yang Diharapkan:** Total belanja dihitung secara deterministik sesuai formula RB-TRX-02.
- **Aturan Bisnis:** RB-TRX-02, RB-MEM-01, RB-MEM-02
- **Use Case Terkait:** UC-04 (Transaksi Kasir POS)
- **Entitas Terdampak:** `sales`, `sale_items`, `products`, `promos`, `members`
- **Skenario Pengujian:** TC-POS-01
- **Status Validasi:** `VALID`

#### FR-POS-002: Penyelesaian Pembayaran Multi-Metode (Tunai, QRIS, Transfer)
- **ID Kebutuhan:** FR-POS-002
- **Nama Kebutuhan:** Eksekusi Pembayaran dan Cetak Struk
- **Deskripsi:** Sistem harus memproses transaksi sesuai metode bayar yang dipilih. Pada pembayaran tunai, sistem menghitung uang kembalian. Pada QRIS, sistem menampilkan kode QR statis. Setelah lunas, transaksi diberi status `SUCCESS`.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `KASIR`
- **Hasil yang Diharapkan:** Record `Sale` dan `SaleItem` tersimpan, stok terpotong otomatis, nomor transaksi `TRX-...` diterbitkan, dan struk dicetak.
- **Aturan Bisnis:** RB-TRX-01, RB-TRX-03, RB-TRX-04, RB-TRX-05
- **Use Case Terkait:** UC-04 (Transaksi Kasir POS)
- **Entitas Terdampak:** `sales`, `sale_items`, `products`, `stock_movements`
- **Skenario Pengujian:** TC-POS-02
- **Status Validasi:** `VALID`

---

### 2.4 Domain Anggota & Promosi (FR-MEM)

#### FR-MEM-001: Pengelolaan Data Anggota Koperasi
- **ID Kebutuhan:** FR-MEM-001
- **Nama Kebutuhan:** Manajemen Anggota Koperasi
- **Deskripsi:** Sistem harus mendukung pencatatan nomor anggota unik (`memberNo`), nama, nomor telepon, alamat, serta status keaktifan anggota.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_SISTEM`, `ADMIN_GUDANG`
- **Hasil yang Diharapkan:** Data anggota tersimpan dan dapat digunakan untuk diskon belanja kasir dan perhitungan SHU tahunan.
- **Aturan Bisnis:** RB-MEM-01, RB-MEM-04
- **Use Case Terkait:** UC-07 (Mengelola Data Anggota)
- **Entitas Terdampak:** `members`
- **Skenario Pengujian:** TC-MEM-01
- **Status Validasi:** `VALID`

#### FR-MEM-002: Konfigurasi Promo Belanja & Diskon Produk
- **ID Kebutuhan:** FR-MEM-002
- **Nama Kebutuhan:** Manajemen Kode Promo & Kupon
- **Deskripsi:** Sistem harus mendukung pembuatan kode promo dengan persentase diskon, tanggal batas waktu (`validUntilEpochMs`), tipe diskon (`transaksi` atau `produk`), serta syarat belanja minimum.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_SISTEM`
- **Hasil yang Diharapkan:** Promo aktif dapat divalidasi oleh kasir saat transaksi belanja.
- **Aturan Bisnis:** RB-MEM-02, RB-MEM-03
- **Use Case Terkait:** UC-08 (Mengelola Promo Diskon)
- **Entitas Terdampak:** `promos`, `products`
- **Skenario Pengujian:** TC-MEM-02
- **Status Validasi:** `VALID`

---

### 2.5 Domain Sinkronisasi Data Lintas Platform (FR-SYNC)

#### FR-SYNC-001: Sinkronisasi PUSH Transaksi dan Mutasi Mobile ke Web
- **ID Kebutuhan:** FR-SYNC-001
- **Nama Kebutuhan:** PUSH Data Offline Gawai ke Server
- **Deskripsi:** Sistem harus menyediakan endpoint REST API untuk menerima batch transaksi penjualan, mutasi stok, dan log audit dari gawai mobile yang dilakukan saat offline, serta memperbarui data sentral secara idempoten.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** Sistem Android (POS Mobile)
- **Hasil yang Diharapkan:** Data offline diintegrasikan ke MySQL dengan status `isSynced = 1` tanpa terjadi duplikasi data.
- **Aturan Bisnis:** RB-SYNC-01 s.d. RB-SYNC-05
- **Use Case Terkait:** UC-09 (Sinkronisasi Data Dua Arah)
- **Entitas Terdampak:** Seluruh 10 tabel basis data
- **Skenario Pengujian:** TC-SYNC-01
- **Status Validasi:** `VALID`

#### FR-SYNC-002: Sinkronisasi PULL Master Data Terkini ke Gawai Mobile
- **ID Kebutuhan:** FR-SYNC-002
- **Nama Kebutuhan:** PULL Pembaruan Produk & Promo ke Gawai
- **Deskripsi:** Sistem harus menyediakan endpoint REST API bagi gawai mobile untuk mengunduh master produk terbaru, kategori, anggota aktif, promo, dan profil koperasi berdasarkan timestamp pembaruan terakhir.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** Sistem Android (POS Mobile)
- **Hasil yang Diharapkan:** Database SQLite lokal gawai mobile memiliki data produk dan harga terkini yang sinkron dengan kantor pusat.
- **Aturan Bisnis:** RB-SYNC-03, RB-SYNC-04
- **Use Case Terkait:** UC-09 (Sinkronisasi Data Dua Arah)
- **Entitas Terdampak:** `products`, `categories`, `members`, `promos`, `settings`
- **Skenario Pengujian:** TC-SYNC-02
- **Status Validasi:** `VALID`

---

### 2.6 Domain Pelaporan & Analisis Manajerial (FR-REP)

#### FR-REP-001: Visualisasi Dashboard Kinerja & SHU Owner
- **ID Kebutuhan:** FR-REP-001
- **Nama Kebutuhan:** Monitoring Finansial Real-Time
- **Deskripsi:** Sistem harus menampilkan total pendapatan kotor, total laba bersih kotor, estimasi akumulasi SHU koperasi, jumlah transaksi hari ini, serta grafik tren penjualan mingguan/bulanan.
- **Sumber:** `Important (P1)`
- **Prioritas:** High
- **Aktor:** `OWNER_PENGAWAS`
- **Hasil yang Diharapkan:** Dashboard analitik informatif dengan metrik finansial terverifikasi.
- **Aturan Bisnis:** RB-ACT-05, RB-MEM-04
- **Use Case Terkait:** UC-10 (Melihat Laporan Finansial & SHU)
- **Entitas Terdampak:** `sales`, `sale_items`, `products`, `settings`
- **Skenario Pengujian:** TC-REP-01
- **Status Validasi:** `VALID`

#### FR-REP-002: Ekspor Laporan Finansial dan Mutasi ke Excel & PDF
- **ID Kebutuhan:** FR-REP-002
- **Nama Kebutuhan:** Ekspor Dokumen Laporan Resmi
- **Deskripsi:** Sistem harus menyediakan fungsi ekspor laporan penjualan, daftar anggota, mutasi persediaan, dan log audit ke dalam format berkas spreadsheet Excel (`.xlsx`) dan dokumen portabel cetak (`.pdf`).
- **Sumber:** `Important (P1)`
- **Prioritas:** Medium
- **Aktor:** `OWNER_PENGAWAS`, `ADMIN_SISTEM`, `ADMIN_GUDANG`
- **Hasil yang Diharapkan:** Berkas unduhan tersusun rapi dengan kop resmi koperasi dan stempel waktu ekspor.
- **Aturan Bisnis:** RB-ACT-05
- **Use Case Terkait:** UC-11 (Mengekspor Laporan Sistem)
- **Entitas Terdampak:** Seluruh entitas pelaporan
- **Skenario Pengujian:** TC-REP-02
- **Status Validasi:** `VALID`

---

### 2.7 Domain Konfigurasi & Audit Sistem (FR-ADM)

#### FR-ADM-001: Konfigurasi Profil Koperasi & Parameter Global
- **ID Kebutuhan:** FR-ADM-001
- **Nama Kebutuhan:** Pengaturan Koperasi, Pajak, Diskon, & QRIS
- **Deskripsi:** Sistem harus menyediakan formulir pengelolaan nama koperasi, alamat kantor, kontak telepon, persentase pajak default, diskon anggota, parameter SHU, koordinat geolokasi, dan pengunggahan gambar QRIS statis.
- **Sumber:** `Mandatory (P0)`
- **Prioritas:** High
- **Aktor:** `ADMIN_SISTEM`
- **Hasil yang Diharapkan:** Data pengaturan tersimpan pada tabel `settings` dan diselaraskan ke seluruh antarmuka.
- **Aturan Bisnis:** RB-ACT-02
- **Use Case Terkait:** UC-12 (Mengelola Pengaturan Koperasi)
- **Entitas Terdampak:** `settings`
- **Skenario Pengujian:** TC-ADM-01
- **Status Validasi:** `VALID`

#### FR-ADM-002: Pemantauan Log Audit Aktivitas Pengguna
- **ID Kebutuhan:** FR-ADM-002
- **Nama Kebutuhan:** Audit Trail Jejak Keamanan
- **Deskripsi:** Sistem harus menampilkan tabel log audit yang mencatat pengguna yang bertindak, aksi yang dilakukan, entitas yang diubah, ID entitas, detail perubahan, dan waktu dalam milidetik.
- **Sumber:** `Important (P1)`
- **Prioritas:** High
- **Aktor:** `ADMIN_SISTEM`
- **Hasil yang Diharapkan:** Log aktivitas tersaji secara kronologis dan tidak dapat disunting (*Immutable*).
- **Aturan Bisnis:** RB-SEC-01, RB-SEC-02
- **Use Case Terkait:** UC-13 (Memantau Log Audit Aktivitas)
- **Entitas Terdampak:** `audit_logs`
- **Skenario Pengujian:** TC-ADM-02
- **Status Validasi:** `VALID`

---

## 3. SPESIFIKASI KEBUTUHAN NONFUNGSIONAL (NFR)

### 3.1 Keamanan Sistem (NFR-SEC)
- **NFR-SEC-01 (Kriptografi Kata Sandi):** Kata sandi pengguna wajib disimpan dalam bentuk hash Bcrypt dengan salt acak yang tidak dapat didekripsi balik secara komputasional.
- **NFR-SEC-02 (Kontrol Akses Peran / RBAC):** Setiap request HTTP ke rute terproteksi wajib melewati filter middleware `CheckRole`; akses tanpa izin langsung menghasilkan error HTTP 403 Forbidden.
- **NFR-SEC-03 (Proteksi Sesi & CSRF):** Seluruh formulir web wajib menyertakan token CSRF; sesi pengguna otomatis kedaluwarsa setelah 120 menit tidak aktif.

### 3.2 Kinerja dan Efisiensi Komputasi (NFR-PERF)
- **NFR-PERF-01 (Waktu Respons POS Kasir):** Waktu respons pencarian produk berbasis barcode harus di bawah 200 ms untuk menjamin kelancaran antrean kasir.
- **NFR-PERF-02 (Waktu Muat Dashboard):** Halaman dashboard utama Owner dan Gudang harus selesai di-render dalam waktu < 1,5 detik pada kondisi beban kerja 10.000 data penjualan.
- **NFR-PERF-03 (Optimalisasi Konsol / CLI):** Bootstrap aplikasi pada lingkungan konsol (pengujian otomatis dan CLI artisan) tidak boleh melakukan pemblokiran reverse DNS, dengan waktu inisiasi pengujian < 2 detik.

### 3.3 Keandalan Sinkronisasi Offline (NFR-REL)
- **NFR-REL-01 (Ketahanan Offline-First):** Aplikasi kasir mobile Android wajib dapat menjalankan 100% siklus penjualan belanja tanpa koneksi internet selama lebih dari 8 jam kerja penuh.
- **NFR-REL-02 (Idempotensi Sinkronisasi):** Kegagalan jaringan di tengah transmisi data yang memicu pengiriman ulang paket tidak boleh menyebabkan duplikasi transaksi pada basis data sentral.
- **NFR-REL-03 (Integritas Mutasi Stok):** Perubahan stok bersamaan antara mobile dan web wajib diintegrasikan menggunakan metode rekonsiliasi delta stok, mencapai 0% *lost updates*.

### 3.4 Integritas Basis Data & Akuntansi (NFR-INT)
- **NFR-INT-01 (Presisi Integer Finansial):** Seluruh nominal uang disimpan dalam tipe data `BigInt` (Rupiah murni) guna mencegah kesalahan pembulatan desimal (*floating point rounding errors*).
- **NFR-INT-02 (Keterlacakan Riwayat / Audit Trail):** Tidak ada data transaksi penjualan atau pergerakan stok yang dapat dihapus secara fisik dari basis data server sentral (*Hard Delete Prevention*).
