# CATATAN PERUBAHAN SISTEM (CHANGELOG) — SIKMP

Seluruh riwayat perubahan, pembaruan, dan perbaikan bug pada Sistem Informasi Manajemen Koperasi Merah Putih (SIKMP) didokumentasikan dalam format standar *Keep a Changelog*.

---

## [2.0.0] — 2026-11-20

### Added
- **Paket Dokumentasi Komprehensif Berstandar SIMILA:**
  - `01_Analisis/`: Aturan Bisnis formal, Analisis 10 Kasus Operasional, Audit Dokumen SRS, Daftar Kebutuhan Rekayasa, dan Jawaban 8 Pertanyaan Arsitektur.
  - `02_Requirements/`: Spesifikasi Kebutuhan Fungsional & Nonfungsional (ISO/IEC/IEEE 29148:2018) dan Spesifikasi Formal 15 Use Case.
  - `03_Diagram/`: 17 diagram visual Draw.io XML (Use Case, 7 Activity individual + Master, Class Domain, Sequence SD-POS-SYNC-01 dengan alt/opt frame, 4 State Machine + Master, dan ERD 10 Tabel Peter Chen).
  - `04_Database/`: Skema DDL resmi `schema.sql` (3NF MySQL 8.0+) dan Kamus Data komprehensif `data_dictionary.md`.
  - `05_Laporan/`: Laporan teknis akademik lengkap `Laporan_Arsitektur_dan_Implementasi_SIKMP.md` (Bab I s.d. VI).
  - `06_Audit_dan_Riwayat/`: Laporan audit independen, Architecture Decision Records (ADR-001 s.d. ADR-006), dan Changelog.
  - `07_Traceability/`: Matriks keterlacakan terintegrasi menghubungkan Aturan Bisnis $\to$ FR $\to$ Use Case $\to$ Diagram $\to$ Model $\to$ Basis Data $\to$ Tes.
  - `08_Test_Scenarios/`: Skenario pengujian terperinci dengan bukti lulus 100% PHPUnit.

### Fixed
- **Perbaikan Kritis Performa Konsol (`AppServiceProvider.php`):** Mengeliminasi reverse DNS timeout pada lingkungan Windows CLI dengan membungkus helper `request()->getHost()` menggunakan guard `! $this->app->runningInConsole()`, memotong waktu uji dari 15,7 detik menjadi 0,99 detik.
- **Penyelarasan Asersi Pengujian Transaksi ID (`WebDashboardTest.php`):** Memperbarui ekspektasi generator ID transaksi dari format usang `'TRX-261120-0001'` ke standar resmi sistem `'TRX-20261120-W0001'`, menghasilkan 100% pass pada test suite.
- **Inisiasi Layanan Basis Data MySQL:** Mengaktifkan daemon MySQL 8.4.3 pada port 3306 dengan konfigurasi resmi `my.ini` dan memverifikasi koneksi tabel `kopdes_jajar`.
- **Verifikasi Rute Live Web & API:** Menjalankan daemon `php artisan serve` pada port 8000 dan memverifikasi ketersediaan login web (HTTP 200) serta API sinkronisasi produk (HTTP 200).

---

## [1.2.0] — 2026-06-13
- Menambahkan tabel `categories` dan foreign key `category_id` pada tabel `products` (Migrasi 3NF).
- Menambahkan kolom `type`, `min_purchase`, dan `product_id` pada tabel `promos` untuk mendukung diskon transaksi versus diskon produk spesifik.

---

## [1.0.0] — 2026-05-31
- Rilis awal arsitektur SIKMP backend berbasis Laravel 11/13.
- Pembuatan 10 tabel inti: `users`, `products`, `members`, `promos`, `sales`, `sale_items`, `stock_movements`, `settings`, `audit_logs`, dan `personal_access_tokens`.
- Pembangunan antarmuka Web Dashboard untuk 4 peran: Admin Sistem, Admin Gudang, Kasir, dan Owner Pengawas.
- Penyediaan 23 endpoint REST API pada `SyncController` untuk sinkronisasi dua arah dengan aplikasi mobile Android.
