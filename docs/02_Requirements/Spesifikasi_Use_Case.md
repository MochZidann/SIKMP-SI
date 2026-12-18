# SPESIFIKASI USE CASE SISTEM INFORMASI MANAJEMEN KOPERASI (SIKMP)

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Spesifikasi Use Case Lengkap (Formal Use Case Specifications)  
**Versi:** 2.0  
**Tanggal Rilis:** 20 November 2026  

---

## 1. DAFTAR USE CASE & PEMETAAN AKTOR

| ID Use Case | Nama Use Case | Aktor Utama | Aktor Sekunder / Sistem | Kategori Domain |
| :---: | :--- | :--- | :--- | :--- |
| **UC-01** | Melakukan Login Akun | Semua Aktor | Sistem Autentikasi | Autentikasi |
| **UC-02** | Melakukan Logout | Semua Aktor | Sistem Manajemen Sesi | Autentikasi |
| **UC-03** | Mengelola Data Produk | `ADMIN_GUDANG`, `ADMIN_SISTEM` | Database MySQL | Inventaris |
| **UC-04** | Transaksi Kasir POS | `KASIR` | Printer Bluetooth, Payment Gateway (QRIS) | Penjualan |
| **UC-05** | Mengelola Mutasi Stok (In/Adjust)| `ADMIN_GUDANG` | Log Audit, Database | Inventaris |
| **UC-06** | Memonitor Persediaan Kritis | `ADMIN_GUDANG`, `OWNER_PENGAWAS` | Sistem Notifikasi Alert | Inventaris |
| **UC-07** | Mengelola Data Anggota | `ADMIN_SISTEM`, `ADMIN_GUDANG` | Database MySQL | Keanggotaan |
| **UC-08** | Mengelola Promo & Kupon | `ADMIN_SISTEM` | Database MySQL | Pemasaran |
| **UC-09** | Sinkronisasi Data Dua Arah | Sistem Android POS | REST API Sync Server | Integrasi |
| **UC-10** | Memantau Dashboard & SHU | `OWNER_PENGAWAS` | Engine Analitik Finansial | Manajerial |
| **UC-11** | Mengekspor Laporan (Excel/PDF) | `OWNER_PENGAWAS`, Admin | Service Export Maatwebsite/DomPDF | Pelaporan |
| **UC-12** | Mengelola Pengaturan Koperasi | `ADMIN_SISTEM` | Database MySQL | Konfigurasi |
| **UC-13** | Memantau Log Audit Aktivitas | `ADMIN_SISTEM` | Audit Trail Repository | Keamanan |
| **UC-14** | Mengelola Pengguna & Hak Akses| `ADMIN_SISTEM` | Password Hasher (Bcrypt) | Keamanan |
| **UC-15** | Backup dan Restore Basis Data | `ADMIN_SISTEM` | Filesystem & MySQL Engine | Pemeliharaan |

---

## 2. SPESIFIKASI FORMAL DETAIL USE CASE

### UC-01: Melakukan Login Akun
- **Aktor Utama:** Semua Aktor (`ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, `OWNER_PENGAWAS`)
- **Deskripsi:** Pengguna memasukkan username dan kata sandi untuk memperoleh otorisasi akses ke sistem.
- **Pemicu:** Pengguna membuka halaman `/login`.
- **Prasyarat:** Akun terdaftar dan berstatus aktif (`isActive = 1`).
- **Pascasyarat Sukses:** Sesi aktif diterbitkan dan pengguna diarahkan ke dashboard sesuai perannya.
- **Pascasyarat Gagal:** Menampilkan pesan galat login; sesi tidak diterbitkan.
- **Alur Utama (Main Flow):**
  1. Pengguna membuka halaman login web atau aplikasi POS.
  2. Sistem menampilkan formulir isian username dan kata sandi.
  3. Pengguna mengisi kredensial dan menekan tombol *Masuk*.
  4. Sistem memverifikasi kecocokan username dan hash Bcrypt kata sandi.
  5. Sistem memeriksa status `isActive == 1`.
  6. Sistem memeriksa apakah `needsPasswordReset == 1`:
     - Jika ya, arahkan ke UC-01a (Alur Alternatif Reset Sandi).
     - Jika tidak, simpan profil pengguna ke sesi `auth_user`.
  7. Sistem mengarahkan pengguna ke dashboard yang sesuai (Admin -> `/admin/dashboard`, Gudang -> `/gudang/dashboard`, Kasir -> `/kasir/dashboard`, Owner -> `/owner/dashboard`).
- **Alur Alternatif:**
  - *4a. Kredensial Salah:* Sistem menampilkan pesan "Username atau password salah" dan mencatat upaya gagal.
  - *5a. Akun Nonaktif:* Sistem menampilkan pesan "Akun Anda telah dinonaktifkan, silakan hubungi administrator".
  - *6a. Reset Sandi Diperlukan:* Sistem mengarahkan ke formulir perubahan sandi baru sebelum membuka akses modul.

---

### UC-04: Transaksi Kasir POS (Pemesanan, Diskon, Pembayaran, Struk)
- **Aktor Utama:** `KASIR`
- **Aktor Sekunder:** Pembeli (Warga / Anggota), Printer Struk Bluetooth
- **Deskripsi:** Kasir memproses transaksi belanja konsumen, memindai barcode, memasukkan diskon kupon atau anggota, menerima pembayaran, memotong stok barang, dan menerbitkan struk pembayaran fisik.
- **Pemicu:** Pelanggan membawa barang belanjaan ke meja kasir.
- **Prasyarat:** Kasir dalam sesi login aktif dan stok barang tersedia di sistem.
- **Pascasyarat Sukses:** Transaksi tercatat dengan status `SUCCESS`, stok berkurang sejumlah kuantitas beli, nomor transaksi `TRX-...` diterbitkan, dan struk tercetak.
- **Alur Utama (Main Flow):**
  1. Kasir membuka menu POS pada gawai mobile Android atau web dashboard.
  2. Kasir memindai barcode produk fisik menggunakan kamera/pemindai atau mengetik nama produk.
  3. Sistem memvalidasi ketersediaan stok produk dan menambahkan item ke keranjang belanja (*cart*).
  4. Jika pembeli adalah anggota koperasi, kasir memilih nomor anggota (`memberNo`): sistem otomatis menerapkan diskon anggota pada keranjang belanja.
  5. Jika terdapat kode promo, kasir memasukkan kupon: sistem memvalidasi syarat belanja minimum dan menerapkan diskon promo.
  6. Sistem menghitung subtotal kotor, potongan diskon, pajak PPN, dan total bayar bersih secara otomatis.
  7. Kasir memilih metode pembayaran (`TUNAI`, `QRIS`, atau `TRANSFER`).
  8. Kasir memasukkan nominal uang yang diterima pelanggan.
  9. Sistem menghitung nominal uang kembalian.
  10. Kasir menekan tombol *Selesaikan Transaksi (Checkout)*.
  11. Sistem menyimpan transaksi penjualan, memotong stok fisik, mencatat pergerakan stok `OUT`, dan mengirim perintah cetak struk ke printer Bluetooth.
- **Alur Alternatif:**
  - *3a. Stok Tidak Cukup:* Sistem menampilkan peringatan "Stok tidak mencukupi untuk kuantitas yang diminta" dan menolak penambahan item.
  - *5a. Kode Promo Tidak Berlaku:* Sistem menampilkan pesan alasan penolakan (misal: "Promo kedaluwarsa" atau "Belanja belum mencapai batas minimum").
  - *8a. Uang Pembayaran Kurang (Tunai):* Sistem menonaktifkan tombol checkout dan menampilkan jumlah kekurangan bayar.

---

### UC-05: Mengelola Mutasi Stok (Stock In & Stock Adjustment)
- **Aktor Utama:** `ADMIN_GUDANG`
- **Deskripsi:** Petugas gudang mencatat penambahan stok dari pemasok (*Stock In*) atau menyesuaikan stok opname (*Stock Adjustment*) secara transaksional.
- **Pemicu:** Kedatangan faktur pengiriman barang supplier atau hasil perhitungan fisik stok gudang.
- **Prasyarat:** Admin gudang login dan produk tujuan telah terdaftar di master data.
- **Pascasyarat Sukses:** Angka stok bertambah/berkurang, rekaman `StockMovement` tersimpan, dan log audit tercatat.
- **Alur Utama (Stock In):**
  1. Admin Gudang memilih menu *Kelola Stok* dan mencari produk terkait.
  2. Menekan tombol *Barang Masuk (Stock In)*.
  3. Memasukkan jumlah kuantitas barang masuk ($\Delta \text{qty} > 0$) dan catatan supplier/no. faktur.
  4. Menekan tombol *Simpan Mutasi*.
  5. Sistem menjalankan *DB Transaction*:
     - Menambah `stock = stock + deltaQty` pada tabel `products`.
     - Menyimpan record pada `stock_movements` bertipe `IN`.
     - Mencatat aktivitas pada `audit_logs`.
  6. Sistem menampilkan pesan sukses dan memperbarui tabel ringkasan stok.
- **Alur Alternatif (Stock Adjustment):**
  - *2a. Penyesuaian Selisih:* Admin memilih *Stock Adjust*, memasukkan delta kuantitas (bisa bernilai negatif) serta alasan wajib (misal: "Barang cacat/rusak"). Sistem memastikan stok akhir $\ge 0$.

---

### UC-09: Sinkronisasi Data Dua Arah (Offline-to-Online)
- **Aktor Utama:** Sistem Android POS (Background Sync Worker)
- **Aktor Sekunder:** REST API Server Laravel (`/api/sync/*`)
- **Deskripsi:** Pertukaran data otomatis antara gawai mobile Android (SQLite lokal) dengan basis data MySQL sentral saat koneksi internet terhubung.
- **Pemicu:** Perangkat mendeteksi ketersediaan jaringan internet atau kasir menekan tombol *Sinkronkan Sekarang*.
- **Prasyarat:** Terdapat transaksi lokal berstatus `isSynced = 0` atau terdapat data master server yang lebih baru.
- **Pascasyarat Sukses:** Seluruh transaksi lokal terkirim ke server, stok terselaraskan secara aditif (delta), dan gawai mobile menerima master produk terkini.
- **Alur Utama (Main Flow):**
  1. Background worker di Android mendeteksi koneksi HTTP aktif ke server.
  2. Gawai mobile mengumpulkan seluruh record lokal yang memiliki `isSynced == 0` (Sales, SaleItems, StockMovements, AuditLogs).
  3. Mobile mengirimkan batch data penjualan ke endpoint `POST /api/sync/sales`.
  4. Server menerima payload JSON, melakukan verifikasi integritas, dan mengeksekusi operasi idempoten `updateOrCreate` berbasis `transactionId`.
  5. Server mengembalikan respons HTTP `200 OK` dengan daftar ID yang berhasil diselaraskan.
  6. Mobile menandai record lokal tersebut menjadi `isSynced = 1`.
  7. Mobile mengirim mutasi stok ke `POST /api/sync/stock-movements`.
  8. Server merekonsiliasi delta stok dan mengembalikan HTTP `200 OK`.
  9. Mobile memanggil endpoint PULL `GET /api/sync/products` untuk mengunduh master produk dan harga terbaru dari web sentral.
  10. Mobile memperbarui database SQLite lokal dengan data terbaru dari server.
- **Alur Pengecualian:**
  - *4a. Gangguan Koneksi di Tengah Transmisi:* Mobile menahan antrean lokal dan menjadwalkan *exponential backoff retry*; tidak ada data yang terhapus di perangkat.

---

### UC-10: Memantau Dashboard Finansial, Tren, & SHU Koperasi
- **Aktor Utama:** `OWNER_PENGAWAS`
- **Deskripsi:** Pemilik dan pengawas koperasi memantau indikator kinerja utama (KPI) finansial koperasi secara menyeluruh.
- **Pemicu:** Owner membuka dashboard `/owner/dashboard`.
- **Prasyarat:** Terautentikasi sebagai `OWNER_PENGAWAS`.
- **Pascasyarat Sukses:** Dashboard merender ringkasan omzet, estimasi laba bersih, parameter SHU, dan grafik penjualan.
- **Alur Utama (Main Flow):**
  1. Owner login dan mengakses dashboard pengawas.
  2. Sistem menghitung agregat finansial:
     - Total pendapatan kotor ($\sum \text{total}$ dari tabel `sales` berstatus `SUCCESS`).
     - Estimasi margin keuntungan bersih kotor ($\sum (\text{unitPrice} - \text{purchasePrice}) \times \text{quantity}$).
     - Estimasi SHU tahunan berbasis `shuParameter`.
     - Jumlah transaksi kasir hari ini.
  3. Sistem memuat daftar produk terlaris (*Top Selling Products*) dan produk dengan stok menipis.
  4. Sistem merender grafik tren penjualan 7 hari terakhir dan 12 bulan terakhir menggunakan visualisasi responsif.
  5. Owner dapat memfilter rentang tanggal laporan atau mencetak rangkuman analitik.
