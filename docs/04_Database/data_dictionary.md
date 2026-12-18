# KAMUS DATA (DATA DICTIONARY) — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Kamus Data Teknis & Spesifikasi Entitas Relasional Basis Data  
**Database Name:** `sikmp` (MySQL 8.0+)  
**Versi:** 2.0  
**Terkait:** [SIKMP_ERD.drawio](file:///c:/laragon/www/api-koperasi-old/docs/03_Diagram/06_ERD/SIKMP_ERD.drawio), [schema.sql](file:///c:/laragon/www/api-koperasi-old/docs/04_Database/schema.sql), [Aturan_Bisnis.md](file:///c:/laragon/www/api-koperasi-old/docs/01_Analisis/Aturan_Bisnis.md)  
**Tanggal:** 20 November 2026  

---

## 1. PENDAHULUAN

Kamus data ini mendokumentasikan 10 tabel relasional yang membentuk skema basis data inti Sistem Informasi Manajemen Koperasi Merah Putih (SIKMP). Struktur basis data dirancang untuk mendukung operasional ritel kasir cepat, pencatatan mutasi inventaris berbasis event, manajemen keanggotaan dan promosi, analitik finansial manajerial, serta sinkronisasi data lintas platform (Android Room/SQLite dan Central MySQL) dengan eliminasi *time-drift* melalui timestamp epoch milidetik.

---

## 2. RINGKASAN ENTITAS RELASIONAL (10 TABEL)

| No | Nama Tabel | Kategori Domain | Deskripsi Singkat | Referensi RB |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `users` | Autentikasi & RBAC | Akun pengguna sentral untuk 4 peran operasional | RB-ACT-01 s.d. 07 |
| 2 | `categories` | Master Data | Pengelompokan kategori barang dagangan | RB-INV-01 |
| 3 | `products` | Inventaris | Master barang dagangan, barcode, harga, & stok | RB-INV-01 s.d. 06 |
| 4 | `members` | Keanggotaan | Data anggota koperasi penerima hak diskon & SHU | RB-MEM-01, 04 |
| 5 | `promos` | Promosi & Kupon | Konfigurasi diskon transaksi & diskon item produk | RB-MEM-02, 03 |
| 6 | `sales` | Penjualan POS | Header transaksi penjualan kasir (web & mobile) | RB-TRX-01 s.d. 06 |
| 7 | `sale_items` | Rincian Penjualan | Komposisi item barang dalam satu transaksi belanja | RB-TRX-02, 05 |
| 8 | `stock_movements` | Log Mutasi Persediaan | Jejak mutasi stok (IN, OUT, ADJUSTMENT) berbasis delta | RB-INV-03, 04 |
| 9 | `settings` | Konfigurasi Global | Profil koperasi, parameter pajak, diskon & SHU | RB-ACT-02, RB-TRX-02 |
| 10 | `audit_logs` | Jejak Keamanan | Log riwayat aktivitas pengguna (Immutable) | RB-SEC-01, 02 |

---

## 3. SPESIFIKASI DETAIL STRUKTUR TABEL

### 3.1 Tabel `users`
Menyimpan data akun pengguna dan penentuan peran (Role-Based Access Control).

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | Identifikator unik akun pengguna |
| `name` | `VARCHAR(255)` | NO | - | - | Nama lengkap resmi pengguna |
| `username` | `VARCHAR(255)` | NO | - | UNIQUE KEY | Nama pengguna unik untuk autentikasi |
| `passwordHash` | `VARCHAR(255)` | NO | - | - | Hash sandi Bcrypt terenkripsi |
| `salt` | `VARCHAR(255)` | NO | - | - | Salt kriptografis penambah entropi sandi |
| `role` | `VARCHAR(255)` | NO | - | INDEX | Hak akses: `ADMIN_SISTEM`, `ADMIN_GUDANG`, `KASIR`, `OWNER_PENGAWAS` |
| `isActive` | `TINYINT(1)` | NO | 1 | - | Status aktif akun (1=Aktif, 0=Nonaktif) |
| `needsPasswordReset`| `TINYINT(1)` | NO | 0 | - | Penanda wajib ubah sandi pada login perdana |
| `createdAtEpochMs` | `BIGINT` | NO | - | - | Waktu pendaftaran akun (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel (Waktu buat) |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel (Waktu ubah) |

---

### 3.2 Tabel `categories`
Menyimpan pengelompokan klasifikasi barang dagangan.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik kategori produk |
| `name` | `VARCHAR(255)` | NO | - | UNIQUE KEY | Nama kategori unik (misal: Sembako, Makanan, Minuman) |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi ke gawai offline |
| `createdAtEpochMs` | `BIGINT` | YES | NULL | - | Waktu pembuatan (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.3 Tabel `products`
Menyimpan master data barang dagangan, kode barcode, harga, saldo stok, dan ambang batas minimum.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik produk |
| `barcode` | `VARCHAR(255)` | YES | NULL | INDEX | Kode barcode fisik produk untuk pemindai POS |
| `name` | `VARCHAR(255)` | NO | - | INDEX | Nama barang dagangan |
| `category` | `VARCHAR(255)` | NO | - | - | Nama kategori denormalisasi untuk gawai mobile lama |
| `category_id` | `BIGINT UNSIGNED` | YES | NULL | FK (`categories.id`), ON DELETE SET NULL | Kunci asing relasi kategori 3NF |
| `price` | `BIGINT` | NO | - | - | Harga jual resmi ke konsumen (Rupiah murni) |
| `purchasePrice` | `BIGINT` | NO | 0 | - | Harga pokok perolehan / pembelian dari pemasok |
| `stock` | `BIGINT` | NO | - | - | Jumlah persediaan fisik barang di toko |
| `minimumStock` | `BIGINT` | NO | 0 | - | Ambang batas minimum untuk peringatan stok menipis |
| `expiredDateEpochMs`| `BIGINT` | YES | NULL | - | Tanggal kedaluwarsa produk (Epoch UTC ms) |
| `imagePath` | `VARCHAR(255)` | YES | NULL | - | Lokasi path berkas gambar produk |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi (1=Tersinkron, 0=Belum) |
| `createdAtEpochMs` | `BIGINT` | NO | - | - | Waktu registrasi produk (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.4 Tabel `members`
Menyimpan data profil anggota koperasi yang berhak atas diskon khusus dan pembagian SHU tahunan.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik anggota |
| `memberNo` | `VARCHAR(255)` | NO | - | UNIQUE KEY | Nomor kartu anggota koperasi unik |
| `name` | `VARCHAR(255)` | NO | - | - | Nama lengkap anggota |
| `phone` | `VARCHAR(255)` | YES | NULL | - | Nomor kontak telepon / WhatsApp |
| `address` | `TEXT` | YES | NULL | - | Alamat domisili lengkap |
| `isActive` | `TINYINT(1)` | NO | 1 | - | Status keanggotaan aktif |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi offline |
| `createdAtEpochMs` | `BIGINT` | NO | - | - | Waktu pendaftaran (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.5 Tabel `promos`
Menyimpan konfigurasi kupon diskon dan potongan harga promosi.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik promo |
| `code` | `VARCHAR(255)` | NO | - | UNIQUE KEY, INDEX | Kode kupon belanja (misal: PROMOHEMAT) |
| `name` | `VARCHAR(255)` | NO | - | - | Nama promosi |
| `description` | `TEXT` | YES | NULL | - | Keterangan syarat dan ketentuan promo |
| `discountPercent` | `DOUBLE` | NO | - | - | Persentase diskon (contoh: 10 untuk 10%) |
| `validUntilEpochMs`| `BIGINT` | NO | - | - | Batas waktu kedaluwarsa kupon (Epoch UTC ms) |
| `type` | `VARCHAR(255)` | NO | 'transaksi'| - | Tipe promo: `transaksi` (seluruh cart) atau `produk` |
| `product_id` | `BIGINT UNSIGNED` | YES | NULL | FK (`products.id`), ON DELETE SET NULL | Kunci asing jika promo khusus item tertentu |
| `min_purchase` | `INT` | YES | NULL | - | Nominal minimal belanja untuk menggunakan promo |
| `isActive` | `TINYINT(1)` | NO | 1 | - | Flag keaktifan promo |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi offline |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.6 Tabel `sales`
Header transaksi penjualan kasir (POS), mencatat identitas transaksi, kasir, dan ringkasan pembayaran.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID auto-increment server |
| `transactionId` | `VARCHAR(255)` | NO | - | UNIQUE KEY | Nomor unik transaksi: `TRX-{YYYYMMDD}-{CHANNEL}{COUNTER}` |
| `cashierId` | `INT` | YES | NULL | Soft FK (`users.id`) | ID akun kasir yang bertugas |
| `subtotal` | `BIGINT` | NO | - | - | Total belanja sebelum diskon & pajak (Rupiah) |
| `discount` | `BIGINT` | NO | 0 | - | Akumulasi potongan diskon promo & anggota |
| `tax` | `BIGINT` | NO | 0 | - | Nilai pajak pertambahan nilai (PPN) |
| `total` | `BIGINT` | NO | - | - | Nilai bersih yang wajib dibayar konsumen |
| `paymentMethod` | `VARCHAR(255)` | NO | 'TUNAI' | - | Metode pembayaran: `TUNAI`, `TRANSFER`, `QRIS` |
| `status` | `VARCHAR(255)` | NO | 'SUCCESS'| - | Status transaksi: `SUCCESS`, `PENDING`, `CANCELLED` |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi cloud |
| `createdAtEpochMs` | `BIGINT` | NO | - | INDEX | Waktu transaksi kasir selesai (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.7 Tabel `sale_items`
Rincian item produk dalam sebuah transaksi penjualan (Hubungan Komposisi dengan `sales`).

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik item transaksi |
| `saleId` | `BIGINT UNSIGNED` | NO | - | FK (`sales.id`), ON DELETE CASCADE | Kunci asing relasi header transaksi |
| `productId` | `INT` | YES | NULL | Soft FK (`products.id`) | ID produk yang dibeli |
| `productName` | `VARCHAR(255)` | NO | - | - | Nama produk saat transaksi terjadi (Snapshot nama) |
| `unitPrice` | `BIGINT` | NO | - | - | Harga satuan produk saat transaksi (Snapshot harga) |
| `quantity` | `INT` | NO | - | - | Jumlah unit produk yang dibeli |
| `lineTotal` | `BIGINT` | NO | - | - | Total harga baris: $\text{unitPrice} \times \text{quantity}$ |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.8 Tabel `stock_movements`
Jejak audit dan rekonsiliasi mutasi stok barang berbasis Event Sourcing.

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik mutasi stok |
| `productId` | `INT` | NO | - | INDEX, Soft FK (`products.id`) | ID produk yang mengalami mutasi stok |
| `userId` | `INT` | YES | NULL | Soft FK (`users.id`) | ID staf yang mengeksekusi mutasi |
| `type` | `VARCHAR(255)` | NO | - | - | Tipe mutasi: `IN` (masuk), `OUT` (keluar), `ADJUSTMENT` (opname) |
| `quantityDelta` | `INT` | NO | - | - | Selisih kuantitas perubahan (positif atau negatif) |
| `note` | `TEXT` | YES | NULL | - | Keterangan/faktur pemasok atau alasan selisih fisik |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi offline |
| `createdAtEpochMs` | `BIGINT` | NO | - | INDEX | Waktu mutasi terjadi (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.9 Tabel `settings`
Menyimpan konfigurasi profil koperasi dan parameter operasional global (Single-Row Pattern).

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik rekaman pengaturan |
| `koperasiName` | `VARCHAR(255)` | NO | '' | - | Nama resmi koperasi unit desa |
| `koperasiAddress` | `TEXT` | YES | NULL | - | Alamat kantor operasional koperasi |
| `koperasiPhone` | `VARCHAR(255)` | NO | '' | - | Nomor kontak telepon resmi |
| `taxPercent` | `DOUBLE` | NO | 0 | - | Persentase pajak default transaksi (contoh: 11%) |
| `discountPercent` | `DOUBLE` | NO | 0 | - | Persentase diskon belanja anggota koperasi (contoh: 5%) |
| `shuParameter` | `DOUBLE` | NO | 0 | - | Persentase laba bersih yang dialokasikan untuk SHU |
| `latitude` | `DOUBLE` | YES | NULL | - | Koordinat lintang geolokasi toko koperasi |
| `longitude` | `DOUBLE` | YES | NULL | - | Koordinat bujur geolokasi toko koperasi |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi ke gawai kasir |
| `updatedAtEpochMs` | `BIGINT` | NO | - | - | Waktu pembaruan profil (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |

---

### 3.10 Tabel `audit_logs`
Menyimpan riwayat jejak audit seluruh tindakan administratif dan transaksional kritis (Immutable).

| Nama Kolom | Tipe Data | Nullable | Default | Constraints | Deskripsi |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | NO | AUTO | PRIMARY KEY | ID unik rekaman log audit |
| `userId` | `INT` | YES | NULL | Soft FK (`users.id`) | ID pengguna yang melakukan tindakan |
| `action` | `VARCHAR(255)` | NO | - | - | Kata kerja aksi: `CREATE`, `UPDATE`, `DELETE`, `LOGIN`, `EXPORT` |
| `entity` | `VARCHAR(255)` | NO | - | - | Nama entitas yang terpengaruh (misal: `Product`, `Member`) |
| `entityId` | `INT` | YES | NULL | - | ID record entitas yang diproses |
| `detail` | `TEXT` | YES | NULL | - | Rincian deskriptif atau payload perubahan sebelum/sesudah |
| `isSynced` | `TINYINT(1)` | NO | 0 | - | Status sinkronisasi offline |
| `createdAtEpochMs` | `BIGINT` | NO | - | INDEX | Waktu pencatatan log (Epoch UTC ms) |
| `created_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
| `updated_at` | `TIMESTAMP` | YES | NULL | - | Timestamp bawaan Laravel |
