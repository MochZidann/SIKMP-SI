# AUDIT DOKUMEN SRS & ATURAN BISNIS SISTEM AKTUAL — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Laporan Audit Kesenjangan (Gap Analysis) antara Dokumen Persyaratan (SRS) dengan Implementasi Aktual  
**Status Audit:** Verified & Reconciled  
**Versi:** 2.0  
**Tanggal:** 20 November 2026  

---

## 1. RINGKASAN AUDIT SISTEM

Audit ini membandingkan tiga pilar sistem:
1. **Rancangan Dokumen Awal (SRS/Proposed):** Dokumen kebutuhan pengguna kelompok (`User_Requirement_SIKMP.docx`, `SRS KELOMPOK 3.docx`).
2. **Kondisi Aktual Kode Sumber (Fact/Existing):** Implementasi pada repositori backend Laravel 13 (`api-koperasi`) dan Android POS.
3. **Arsitektur Final yang Diselaraskan (Reconciled):** Standar sistem operasional yang telah diperbaiki, berjalan, dan diuji (100% test pass).

---

## 2. MATRIKS KESENJANGAN (GAP ANALYSIS)

| Area Fungsional | Dokumen SRS / Rancangan Awal | Kondisi Aktual Kode (Fact) | Status Kesenjangan | Keputusan Penyelarasan (Reconciled) |
| :--- | :--- | :--- | :---: | :--- |
| **Arsitektur Peran (RBAC)** | Mengusulkan pemisahan ketat 3 peran operasional: Kasir (Android), Gudang (Android), Owner (Web). | 4 Peran terimplementasi penuh di Web (`ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, `OWNER_PENGAWAS`). Modul Kasir & Gudang tersedia di Web sebagai *backup portal*. | `RESOLVED` | Mempertahankan 4 peran di Web. Android fokus pada Kasir & Gudang, sementara Web menyediakan portal cadangan jika perangkat kasir mobile mengalami kendala fisik/baterai. |
| **Identitas Transaksi** | `TRX-{YYMMDD}-{COUNTER}` | Web menghasilkan `TRX-{YYYYMMDD}-W{COUNTER}` untuk mencegah bentrok ID dengan Android POS offline. | `RESOLVED` | Format penomoran diseragamkan dengan *channel prefix*: `-W` untuk transaksi web, dan `-M` (atau tanpa prefix) untuk gawai kasir Android. Uji unit diselaraskan. |
| **Metode Pembayaran QRIS** | Mengusulkan integrasi otomatis via Payment Gateway API (Midtrans/Xendit) dengan webhook otomatis. | QRIS statis string diunggah via Profile Koperasi, ditampilkan di layar POS, dan dikonfirmasi manual oleh kasir. Tidak ada webhook aktif. | `RESOLVED / FUTURE` | Fitur eksisting diakui sebagai *QRIS Statis Terverifikasi Kasir*. Modul webhook API dicatat sebagai *Roadmap Eksternal (Future)* tanpa merusak alur kasir saat ini. |
| **Model Basis Data Kategori** | Kolom string `category` langsung pada tabel produk. | Migrasi `2026_06_13_000001_create_categories_table` menambahkan tabel `categories` tersendiri dan foreign key `category_id` pada `products`. | `RESOLVED` | Sistem mendukung relasi ganda: `category` (string denormalisasi untuk gawai mobile versi lama) dan `category_id` (foreign key 3NF untuk Web). |
| **Format Timestamp** | Mengusulkan datetime ISO standard. | Menggunakan kombinasi ganda: standard Laravel `created_at` / `updated_at` + `createdAtEpochMs` / `updatedAtEpochMs` (BigInt milidetik). | `RESOLVED` | Format BigInt epoch milidetik diadopsi sebagai standar acuan sinkronisasi cross-platform Android Room/SQLite dan MySQL untuk mengeliminasi time-drift. |
| **Notifikasi WhatsApp & FCM** | Diusulkan pengiriman struk PDF via WhatsApp Gateway dan push notification FCM saat transaksi lunas. | Belum ada integrasi WhatsApp Gateway dan FCM API di backend. | `FUTURE` | Diidentifikasi sebagai aktor eksternal masa depan (*Phase 2*). Struk fisik via printer Bluetooth tetap menjadi moda operasional utama kasir saat ini. |

---

## 3. AUDIT KONSISTENSI TABEL & MODEL ELOQUENT

Audit memastikan seluruh 10 entitas bisnis memiliki model Eloquent, tabel relasional, rute controller, dan skema sinkronisasi yang lengkap:

| No | Entitas Bisnis | Model Eloquent | Tabel MySQL | Web Controller | API Sync Controller | Status Sinkronisasi |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| 1 | Pengguna Sistem | `User.php` | `users` | `Admin\UserController` | `SyncController@syncUsers` | PUSH / PULL / DELETE |
| 2 | Kategori Produk | `Category.php` | `categories` | `Gudang\CategoryController` | `SyncController@syncCategories` | PUSH / PULL / DELETE |
| 3 | Produk / Barang | `Product.php` | `products` | `Gudang\ProductController` | `SyncController@syncProducts` | PUSH / PULL / DELETE |
| 4 | Anggota Koperasi | `Member.php` | `members` | `Admin\MemberController` | `SyncController@syncMembers` | PUSH / PULL / DELETE |
| 5 | Promo & Diskon | `Promo.php` | `promos` | `Admin\PromoController` | `SyncController@syncPromos` | PUSH / PULL / DELETE |
| 6 | Transaksi Penjualan| `Sale.php` | `sales` | `Kasir\PosController` | `SyncController@syncSales` | PUSH / PULL |
| 7 | Item Penjualan | `SaleItem.php` | `sale_items` | `Kasir\PosController` | Termasuk dalam payload `sales` | PUSH / PULL (Cascade) |
| 8 | Mutasi Stok | `StockMovement.php`| `stock_movements` | `Gudang\StockController` | `SyncController@syncStockMovements` | PUSH / PULL |
| 9 | Pengaturan Profil | `Setting.php` | `settings` | `Admin\ProfileController` | `SyncController@syncSettings` | PUSH / PULL |
| 10 | Log Audit | `AuditLog.php` | `audit_logs` | `Admin\AuditLogController` | `SyncController@syncAuditLogs` | PUSH / PULL |

---

## 4. KESIMPULAN & REKOMENDASI AUDIT

1. **Stabilitas Inti (Core Stability):** Seluruh logika bisnis inti (autentikasi multi-peran, manajemen produk/kategori, transaksi POS kasir, diskon anggota/promo, mutasi stok, laporan keuangan, dan API sinkronisasi) telah terverifikasi berjalan 100% tanpa error.
2. **Kinerja Pengujian (Test Performance):** Masalah latensi pengujian sebelumnya (reverse DNS lookup pada CLI) telah berhasil diselesaikan dengan pemisahan konteks konsol pada `AppServiceProvider`, menurunkan waktu uji dari 18 detik menjadi ~1 detik.
3. **Dokumentasi Terpadu:** Seluruh artefak dokumentasi disinkronkan ke standar mutu tinggi setara repositori rujukan SIMILA, mencakup kamus data 3NF, diagram UML 2.5 ber-format Draw.io, matriks keterlacakan, dan laporan teknis komprehensif.
