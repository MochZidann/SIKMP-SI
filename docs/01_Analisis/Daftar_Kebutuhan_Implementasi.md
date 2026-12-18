# DAFTAR KEBUTUHAN IMPLEMENTASI & BACKLOG REKAYASA SISTEM — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Backlog Kebutuhan Rekayasa Perangkat Lunak & Prioritas Implementasi  
**Versi:** 2.0  
**Tanggal:** 20 November 2026  

---

## 1. TAKSONOMI TINGKAT PRIORITAS

- **P0 (Kritis / Wajib Operasional):** Fitur yang wajib berfungsi agar sistem dapat melayani transaksi dasar kasir, inventaris gudang, keamanan, dan sinkronisasi data sentral.
- **P1 (Penting / Manajerial):** Fitur yang mendukung efisiensi operasional, pelaporan manajerial, dan penjaminan mutu data.
- **P2 (Pengembangan / Lanjutan):** Fitur automasi eksternal, integrasi pembayaran digital otomatis, dan notifikasi pihak ketiga.

---

## 2. MATRIKS BACKLOG IMPLEMENTASI SISTEM

| ID Task | Domain | Modul / Fitur | Deskripsi Teknis | Status Aktual | Prioritas |
| :--- | :--- | :--- | :--- | :---: | :---: |
| **ENG-01** | Arsitektur | Optimalisasi Bootstrap Console | Menghilangkan reverse DNS delay pada `AppServiceProvider` saat CLI/Testing berjalan | `SELESAI (100%)` | P0 |
| **ENG-02** | Keamanan | Enkripsi Bcrypt & Salt Akun | Penyimpanan sandi pengguna menggunakan hashing Bcrypt dengan salt terproteksi | `SELESAI (100%)` | P0 |
| **ENG-03** | Keamanan | Middleware Hak Akses Multi-Peran | Penegakan RBAC untuk `ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, `OWNER_PENGAWAS` | `SELESAI (100%)` | P0 |
| **ENG-04** | Master Data | CRUD Pengguna & Force Reset | Pembuatan pengguna baru dengan bendera `needsPasswordReset` dan toggle aktif | `SELESAI (100%)` | P0 |
| **ENG-05** | Master Data | Master Produk & Barcode | Manajemen data barang lengkap dengan barcode, harga jual, harga beli, dan safety stock | `SELESAI (100%)` | P0 |
| **ENG-06** | Master Data | Kategori Produk Berelasi | Migrasi relasi 1-to-N antara `categories` dan `products` dengan fallback string | `SELESAI (100%)` | P0 |
| **ENG-07** | Inventaris | Mutasi Stok (In, Out, Adjust) | Pencatatan setiap perubahan stok ke tabel `stock_movements` secara transaksional | `SELESAI (100%)` | P0 |
| **ENG-08** | Transaksi | Kasir POS Web & Mobile | Antarmuka kasir cepat, pemindaian barcode, diskon anggota, pajak, dan cetak struk | `SELESAI (100%)` | P0 |
| **ENG-09** | Transaksi | Standarisasi Format Transaksi ID | Penyeragaman generator ID: `TRX-{YYYYMMDD}-W{COUNTER}` untuk mencegah tabrakan data | `SELESAI (100%)` | P0 |
| **ENG-10** | Promosi | Kupon Transaksi & Diskon Item | Logika kalkulasi promo bertipe belanja minimum (`min_purchase`) dan diskon produk spesifik | `SELESAI (100%)` | P0 |
| **ENG-11** | Sinkronisasi | Endpoint RESTful Sync PUSH/PULL | 23 metode sinkronisasi data dua arah pada `SyncController` dengan epoch milliseconds | `SELESAI (100%)` | P0 |
| **ENG-12** | Sinkronisasi | Resolusi Konflik Delta Stok | Algoritma integrasi perubahan stok menggunakan $\Delta \text{qty}$ untuk menghindari Lost Update | `SELESAI (100%)` | P0 |
| **ENG-13** | Pelaporan | Dashboard Keuangan Owner | Ringkasan omzet kotor, laba bersih, estimasi SHU, tren penjualan harian dan bulanan | `SELESAI (100%)` | P1 |
| **ENG-14** | Pelaporan | Ekspor Laporan Excel & PDF | Ekspor data laporan penjualan, mutasi stok, dan log audit menggunakan Maatwebsite & DomPDF | `SELESAI (100%)` | P1 |
| **ENG-15** | Pengujian | Otomasi Uji Fitur & Regresi | Test suite Feature Test PHPUnit untuk seluruh rute web dashboard kasir, admin, dan gudang | `SELESAI (100%)` | P0 |
| **ENG-16** | Pembayaran | Integrasi Payment Gateway API | Webhook callback transaksi QRIS Dinamis Midtrans/Xendit | `ROADMAP (P2)` | P2 |
| **ENG-17** | Notifikasi | WhatsApp & Push Notification FCM | Otomasi pengiriman struk digital ke nomor WhatsApp pembeli dan notifikasi tablet kasir | `ROADMAP (P2)` | P2 |
