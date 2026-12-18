# 🏢 Sistem Informasi Manajemen Koperasi Merah Putih (SIKMP)

[![Laravel 13](https://img.shields.io/badge/Laravel-13.16.1-red.svg)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3.30-blue.svg)](https://php.net)
[![MySQL 8.4](https://img.shields.io/badge/MySQL-8.4.3-orange.svg)](https://mysql.com)
[![PHPUnit 11](https://img.shields.io/badge/PHPUnit-11.5.54-brightgreen.svg)](https://phpunit.de)
[![Tests](https://img.shields.io/badge/Tests-100%25%20PASS-success.svg)](#pengujian-otomatis-phpunit)
[![License](https://img.shields.io/badge/Author-Moch.%20Zidan%20Akbar%20Maulana-indigo.svg)](#identitas-pengembang)

**Sistem Informasi Manajemen Koperasi Merah Putih (SIKMP)** adalah platform manajemen perkoperasian modern dan sistem kasir ritel (*Point of Sale*) terpadu yang dirancang untuk **Koperasi Merah Putih Desa Jajar**. Sistem ini menggabungkan **Portal Web Dashboard Laravel** sebagai pusat kendali (*Single Source of Truth*) dengan **REST API Sinkronisasi Idempoten** untuk mendukung aplikasi kasir mobile Android berarsitektur *Hybrid Offline-First*.

---

## 👤 Identitas Pengembang

| Atribut | Keterangan |
| :--- | :--- |
| **Nama** | **Moch. Zidan Akbar Maulana** |
| **NIM** | `243107030054` |
| **Repositori** | [https://github.com/MochZidann/SIKMP-SI](https://github.com/MochZidann/SIKMP-SI.git) |

---

## ✨ Fitur-Fitur Lengkap Sistem

### 🔐 Autentikasi, Keamanan & Aksesibilitas Global
- **Multi-Role RBAC (Role-Based Access Control):** Pemisahan hak akses ketat untuk 4 peran (`ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, `OWNER_PENGAWAS`).
- **Keamanan Kredensial:** Hashing kata sandi menggunakan salted hash (`PasswordHasher`) yang kompatibel antara Web Laravel dan Mobile POS.
- **Audit Log Terpadu:** Pencatatan otomatis setiap aktivitas login, logout, perubahan data master, stok, transaksi, dan ekspor laporan.
- **Command Palette (`Cari Menu`):** Pencarian menu cepat lintas modul langsung dari header dashboard.
- **Mode Aksesibilitas (`Teks Besar`) & Panduan Pengguna (`Panduan`):** Dukungan perbesaran teks dan modal panduan interaktif di setiap halaman.

### 1️⃣ Admin Sistem (`ADMIN_SISTEM`)
- **Beranda Admin:** Ringkasan total pengguna, total anggota, promo aktif, tombol aksi cepat, dan 10 log aktivitas terbaru.
- **Kelola Akun Staf:** CRUD akun pengguna (Admin, Gudang, Kasir, Owner), reset kata sandi, dan aktivasi/nonaktifkan akun.
- **Daftar Anggota Koperasi:** CRUD data anggota koperasi, status keanggotaan aktif/nonaktif, serta ekspor daftar anggota ke **Excel** & **PDF**.
- **Diskon & Kupon Promo:** Konfigurasi kode kupon promo, tipe diskon (persentase/nominal), minimum pembelian, target produk, masa berlaku, dan toggle status aktif.
- **Profil Koperasi & QRIS:** Pengaturan nama toko, alamat, telepon, pajak, diskon default, parameter SHU, serta unggah/hapus gambar kode **QRIS**.
- **Catatan Aktivitas (Audit Log):** Penelusuran riwayat kerja seluruh staf dengan filter dan ekspor **Excel** & **PDF**.
- **Cadangan Data (Database):** Ekspor (*backup*) dan impor (*restore*) basis data langsung dari panel admin.

### 2️⃣ Admin Gudang (`ADMIN_GUDANG`)
- **Beranda Gudang:** Ringkasan kesehatan stok, produk stok menipis, dan aktivitas inventaris.
- **Kelola Produk & Barcode:** CRUD master produk lengkap dengan foto produk, kategori, harga beli/jual, stok minimum, lookup barcode, dan ekspor katalog ke **Excel**.
- **Manajemen Kategori:** Pengelolaan kategori barang (Sembako, Minuman, Snack & Camilan, Perawatan Diri, Alat Tulis, Kebutuhan Rumah).
- **Stok Masuk & Penyesuaian (*Stock In & Adjustment*):** Pencatatan barang masuk dari pemasok dan penyesuaian stok opname dengan riwayat mutasi tercatat.
- **Laporan Mutasi Stok:** Analisis pergerakan stok masuk/keluar berbasis grafik interaktif dan ekspor **Excel**.
- **Akses Bersama Anggota & Promo:** Pengelolaan data anggota dan promo operasional.

### 3️⃣ Kasir (`KASIR`)
- **Beranda Kasir:** Ringkasan transaksi penjualan harian dan akses cepat ke POS.
- **Point of Sale (POS) Interaktif:**
  - Pencarian produk instan dan pemindaian barcode.
  - Filter kategori produk dan tampilan grid katalog dengan foto & indikator sisa stok.
  - Keranjang belanja real-time, validasi kode promo, dan perhitungan otomatis subtotal, diskon, serta total bayar.
  - Metode pembayaran **Tunai** dan **QRIS**.
  - **Quick Add:** Tambah barang baru dan daftar anggota baru langsung dari layar kasir tanpa meninggalkan transaksi.
  - Dukungan **Buka Layar Baru** untuk melayani multi-antrean dan cetak struk transaksi.
- **Daftar Barang:** Pengecekan harga jual dan ketersediaan stok secara cepat (*read-only*).
- **Retur Barang:** Pengelolaan pengembalian atau penukaran barang berdasarkan item transaksi penjualan yang tercatat.
- **Laporan Jualan:** Catatan omzet harian kasir, grafik penjualan, cetak ulang struk **PDF**, dan ekspor laporan **PDF**.

### 4️⃣ Owner / Pengawas (`OWNER_PENGAWAS`)
- **Executive Dashboard:** Pemantauan pendapatan hari ini, jumlah transaksi, peringatan stok rendah, grafik tren penjualan 7 hari, Top 5 produk terlaris, serta ekspor ringkasan **PDF** & **Excel**.
- **Laporan Jualan & Laba:** Analisis omzet, total modal (HPP), margin keuntungan bersih kotor, grafik performa, dan ekspor **PDF** & **Excel**.
- **Laporan Nilai Stok:** Valuasi total aset inventaris dan pemantauan produk mendekati kedaluwarsa, lengkap dengan ekspor **PDF** & **Excel**.
- **Barang Laris & Macet (*Inventory Health*):** Analisis perputaran barang (*fast-moving* vs *slow-moving*) untuk pengambilan keputusan pengadaan.

### 🔄 REST API Sinkronisasi Mobile POS (`/api/sync/*`)
- **PUSH (`POST`):** `/api/sync/users`, `/members`, `/products`, `/categories`, `/promos`, `/stock-movements`, `/sales`, `/settings`, `/audit-logs`.
- **PULL (`GET`):** `/api/sync/users`, `/members`, `/products`, `/categories`, `/promos`, `/stock-movements`, `/sales`, `/settings`, `/audit-logs`.
- **DELETE (`DELETE`):** Penghapusan entitas tersinkronisasi untuk `users`, `members`, `products`, `promos`, dan `categories`.
- **Health Check:** `GET /api/ping` mengembalikan status koneksi API (`{"message": "pong"}`).

---

## 📸 Galeri Screenshot Aplikasi

### 🔐 Halaman Login
| Halaman Login Multi-Role |
| :---: |
| ![Halaman Login](docs/screenshots/01_login.png) |

### 🛡️ Modul Admin Sistem
| Beranda Admin | Kelola Akun Staf |
| :---: | :---: |
| ![Beranda Admin](docs/screenshots/02_admin_dashboard.png) | ![Kelola Akun Staf](docs/screenshots/03_admin_users.png) |

| Daftar Anggota Koperasi | Diskon & Kupon Promo |
| :---: | :---: |
| ![Daftar Anggota](docs/screenshots/04_admin_members.png) | ![Diskon & Promo](docs/screenshots/05_admin_promos.png) |

| Profil Koperasi & QRIS | Catatan Aktivitas (Audit Log) |
| :---: | :---: |
| ![Profil Koperasi](docs/screenshots/06_admin_profile.png) | ![Audit Log](docs/screenshots/07_admin_audit_logs.png) |

| Cadangan Data (Backup & Restore) |
| :---: |
| ![Cadangan Data](docs/screenshots/08_admin_database.png) |

### 📦 Modul Admin Gudang
| Beranda Gudang | Kelola Produk & Barcode |
| :---: | :---: |
| ![Beranda Gudang](docs/screenshots/09_gudang_dashboard.png) | ![Kelola Produk](docs/screenshots/10_gudang_products.png) |

| Stok Masuk & Penyesuaian | Laporan Mutasi Stok |
| :---: | :---: |
| ![Stok Masuk](docs/screenshots/11_gudang_stock.png) | ![Laporan Mutasi Stok](docs/screenshots/12_gudang_reports.png) |

### 🛒 Modul Kasir & Point of Sale (POS)
| Beranda Kasir | Point of Sale (POS) |
| :---: | :---: |
| ![Beranda Kasir](docs/screenshots/13_kasir_dashboard.png) | ![Point of Sale](docs/screenshots/14_kasir_pos.png) |

| Retur Barang | Laporan Penjualan Kasir |
| :---: | :---: |
| ![Retur Barang](docs/screenshots/15_kasir_retur.png) | ![Laporan Kasir](docs/screenshots/16_kasir_reports.png) |

### 📊 Modul Owner / Pengawas
| Executive Dashboard | Laporan Jualan & Laba |
| :---: | :---: |
| ![Executive Dashboard](docs/screenshots/17_owner_dashboard.png) | ![Laporan Jualan & Laba](docs/screenshots/18_owner_sales_report.png) |

| Kesehatan Inventaris (Laris & Macet) |
| :---: |
| ![Kesehatan Inventaris](docs/screenshots/19_owner_inventory_health.png) |

---

## 📁 Struktur Direktori Proyek

```text
SIKMP-SI/
├── app/                         # Core aplikasi Laravel (Models, Controllers, Helpers, Middleware)
├── bootstrap/                   # Booting framework & service providers
├── config/                      # Konfigurasi aplikasi, database, auth, dan layanan
├── database/                    # Migrations, Factories & Seeders (36 produk + kategori + akun default)
├── docker/                      # Konfigurasi container Docker
├── docs/                        # Dokumentasi rekayasa lengkap, diagram UML/ERD, SQL & screenshots
│   ├── 01_Analisis/             # Aturan bisnis, analisis kasus operasional, backlog & arsitektur
│   ├── 02_Requirements/         # Spesifikasi FR/NFR (ISO/IEC/IEEE 29148) & Use Case
│   ├── 03_Diagram/              # Diagram UML 2.5 & ERD (.drawio + PNG/JPG)
│   ├── 04_Database/             # DDL schema.sql & Kamus Data (data_dictionary.md)
│   ├── 05_Laporan/              # Laporan arsitektur & implementasi komprehensif
│   ├── 06_Audit_dan_Riwayat/    # Audit report, ADR (Decision Log) & Changelog
│   ├── 07_Traceability/         # Matriks keterlacakan kebutuhan end-to-end
│   ├── 08_Test_Scenarios/       # Skenario pengujian & bukti uji PHPUnit
│   ├── Dokumen_Sumber/          # Dokumen rujukan awal proyek
│   └── screenshots/             # Screenshot seluruh antarmuka web aplikasi
├── public/                      # Entry point web & aset publik
├── resources/                   # Blade templates, CSS, dan JS (Vite + Tailwind)
├── routes/                      # Definisi route Web Dashboard & REST API Sync
├── storage/                     # File storage, logs & cache
├── tests/                       # Unit & Feature test suites (PHPUnit)
├── Dockerfile                   # Image build aplikasi
├── composer.json                # Dependensi PHP & Laravel
├── package.json                 # Dependensi frontend Vite
└── phpunit.xml                  # Konfigurasi pengujian PHPUnit
```

---

## 🚀 Panduan Menjalankan Sistem (Quick Start)

### Prasyarat Lingkungan
- **PHP:** 8.3+
- **Composer:** 2.x
- **Node.js & NPM:** 18+ / 20+
- **Database:** MySQL 8.0+ / 8.4+ (atau Laragon di Windows)

### Langkah Instalasi

1. **Clone Repositori**
   ```bash
   git clone https://github.com/MochZidann/SIKMP-SI.git
   cd SIKMP-SI
   ```

2. **Instal Dependensi Backend & Frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sikmp
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi & Seeding Database**
   Pastikan database `sikmp` sudah dibuat di MySQL, lalu jalankan:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Jalankan Server Aplikasi**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Akses aplikasi di browser melalui: `http://127.0.0.1:8000/login`

---

## 🔑 Akun Demo Default

| Peran (`Role`) | Username | Password |
| :--- | :--- | :--- |
| **Admin Sistem** | `admin` | `123456` |
| **Admin Gudang** | `gudang` | `123456` |
| **Kasir** | `kasir` | `123456` |
| **Owner / Pengawas** | `owner` | `123456` |

---

## 🧪 Pengujian Otomatis (PHPUnit)

Verifikasi seluruh fitur menggunakan PHPUnit:
```bash
php artisan test
```
Hasil pengujian terbaru:
- **11 tests, 31 assertions — 100% PASS** (`Unit\ExampleTest`, `Feature\ExampleTest`, `Feature\WebDashboardTest`).

---

## 📚 Indeks Dokumentasi Teknis

| Dokumen | Lokasi | Keterangan |
| :--- | :--- | :--- |
| **Indeks Dokumentasi** | [docs/INDEX.md](docs/INDEX.md) | Master indeks seluruh dokumentasi |
| **Ringkasan Eksekutif** | [docs/EXECUTIVE_SUMMARY.md](docs/EXECUTIVE_SUMMARY.md) | Gambaran eksekutif sistem SIKMP |
| **Dokumentasi API** | [docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md) | Spesifikasi endpoint REST API Sync |
| **Aturan Bisnis** | [docs/01_Analisis/Aturan_Bisnis.md](docs/01_Analisis/Aturan_Bisnis.md) | Aturan bisnis formal & validasi domain |
| **Spesifikasi FR & NFR** | [docs/02_Requirements/Kebutuhan_Fungsional_dan_Nonfungsional.md](docs/02_Requirements/Kebutuhan_Fungsional_dan_Nonfungsional.md) | Standar ISO/IEC/IEEE 29148 |
| **Skema Database SQL** | [docs/04_Database/schema.sql](docs/04_Database/schema.sql) | DDL skema relasional 3NF |
| **Kamus Data** | [docs/04_Database/data_dictionary.md](docs/04_Database/data_dictionary.md) | Detail tabel, kolom, dan relasi |
| **Laporan Implementasi** | [docs/05_Laporan/Laporan_Arsitektur_dan_Implementasi_SIKMP.md](docs/05_Laporan/Laporan_Arsitektur_dan_Implementasi_SIKMP.md) | Laporan teknis lengkap Bab I–VI |
| **Laporan Audit** | [docs/06_Audit_dan_Riwayat/AUDIT_REPORT.md](docs/06_Audit_dan_Riwayat/AUDIT_REPORT.md) | Audit kualitas kode & Quality Gate |
| **Skenario Pengujian** | [docs/08_Test_Scenarios/Skenario_Pengujian.md](docs/08_Test_Scenarios/Skenario_Pengujian.md) | Rencana & bukti pengujian sistem |
