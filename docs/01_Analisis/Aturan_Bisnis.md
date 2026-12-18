# BASELINE ATURAN BISNIS SISTEM INFORMASI MANAJEMEN KOPERASI MERAH PUTIH (SIKMP)

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih Desa Jajar  
**Dokumen:** Baseline Aturan Bisnis & Logika Domain Sistem Terintegrasi  
**Sumber Kebenaran:** Dokumen Rancangan Proyek, User Requirements SIKMP, Analisis Source Code Aktual (Laravel 13 + Android Native/Flutter)  
**Status Baseline:** Final — Verified & Labeled  
**Versi:** 2.0  
**Tanggal Rilis:** 20 November 2026  

---

## 1. TAKSONOMI PELABELAN SUMBER ATURAN

Setiap aturan bisnis dalam dokumen ini memiliki penanda sumber resmi:
- **`[SYSTEM]`**: Aturan operasional dasar perkoperasian dan alur sistem informasi manajemen ritel/POS yang wajib dipenuhi.
- **`[BUSINESS DECISION]`**: Keputusan desain bisnis dan arsitektur teknis yang disepakati untuk menjamin integritas transaksi offline-to-online, pembagian peran, dan konsistensi data.
- **`[ASSUMPTION]`**: Asumsi teknis atau parameter operasional default yang diterapkan pada sistem (dapat disesuaikan melalui menu konfigurasi profil koperasi).
- **`[FUTURE]`**: Rencana peningkatan fitur mendatang (seperti integrasi Payment Gateway otomatis dan Push Notification FCM).

---

## 2. BAGIAN A: ATURAN OPERASIONAL & PERAN PENGGUNA (`RB-ACT`)

Sistem beroperasi dengan **4 Peran Operasional Internal** dan **3 Aktor Eksternal**:

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-ACT-01** | Pengguna sistem wajib terautentikasi melalui username unik dan kata sandi ter-hash (Bcrypt dengan salt) sebelum mengakses fungsi sistem. | `[SYSTEM]` |
| **RB-ACT-02** | Pengguna dengan peran `ADMIN_SISTEM` berwenang mengelola akun pengguna, master data anggota, konfigurasi promo, pengaturan profil koperasi, log audit, dan backup/restore basis data. | `[SYSTEM]` |
| **RB-ACT-03** | Pengguna dengan peran `ADMIN_GUDANG` berwenang mengelola master data produk, kategori produk, pencatatan barang masuk (*Stock In*), penyesuaian stok (*Stock Adjustment*), dan memantau laporan mutasi persediaan. | `[SYSTEM]` |
| **RB-ACT-04** | Pengguna dengan peran `KASIR` berwenang melakukan pemindaian barcode produk, kalkulasi keranjang belanja, penerapan promo/diskon anggota, pemrosesan transaksi penjualan (Tunai, QRIS, Transfer), pencetakan struk, dan peninjauan riwayat transaksi shift harian. | `[SYSTEM]` |
| **RB-ACT-05** | Pengguna dengan peran `OWNER_PENGAWAS` memiliki hak akses eksklusif untuk memantau performa penjualan, margin keuntungan kotor, tren transaksi harian/bulanan, stok menipis/kedaluwarsa, estimasi Sisa Hasil Usaha (SHU), serta mengekspor laporan keuangan dalam format Excel dan PDF. | `[SYSTEM]` |
| **RB-ACT-06** | Pengguna yang dinonaktifkan (`isActive = false`) otomatis ditolak saat melakukan login di portal Web maupun saat melakukan sinkronisasi dari aplikasi mobile. | `[BUSINESS DECISION]` |
| **RB-ACT-07** | Pengguna dengan bendera `needsPasswordReset = true` wajib memperbarui kata sandi saat pertama kali berhasil login sebelum dapat mengakses menu operasional. | `[BUSINESS DECISION]` |

---

## 3. BAGIAN B: INVENTARIS, PRODUK, DAN MUTASI STOK (`RB-INV`)

```
+------------------------------------+          +------------------------------------+
|              Category              | 1      * |              Product               |
+------------------------------------+----------+------------------------------------+
| id: BigInt {PK}                    |          | id: BigInt {PK}                    |
| name: String {UK}                  |          | barcode: String {Index}            |
| isSynced: Boolean                  |          | name: String {Index}               |
| createdAtEpochMs: BigInt           |          | category_id: BigInt {FK}           |
+------------------------------------+          | price: BigInt (Harga Jual)         |
                                                | purchasePrice: BigInt (Harga Beli) |
                                                | stock: BigInt                      |
                                                | minimumStock: BigInt               |
                                                | expiredDateEpochMs: BigInt         |
                                                +------------------------------------+
```

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-INV-01** | Setiap produk terdaftar wajib memiliki nama produk, kategori, harga jual (`price`), dan jumlah stok fisik (`stock`). Barcode bersifat opsional namun sangat direkomendasikan untuk efisiensi POS. | `[SYSTEM]` |
| **RB-INV-02** | Nilai `price` (harga jual ke konsumen) harus lebih besar atau sama dengan `purchasePrice` (harga pokok pembelian) untuk menjamin margin positif koperasi. | `[BUSINESS DECISION]` |
| **RB-INV-03** | Setiap perubahan angka stok fisik TIDAK BOLEH dilakukan secara *arbitrary write* tanpa pencatatan audit. Setiap penambahan atau pengurangan stok wajib menghasilkan entitas `StockMovement`. | `[BUSINESS DECISION]` |
| **RB-INV-04** | Tipe pergerakan stok terdiri dari: `IN` (barang masuk dari supplier), `OUT` (barang keluar akibat transaksi penjualan atau retur), dan `ADJUSTMENT` (penyesuaian stok opname akibat barang hilang/rusak/selisih fisik). | `[SYSTEM]` |
| **RB-INV-05** | Jika stok produk berada di bawah atau sama dengan `minimumStock`, sistem wajib memberikan indikator peringatan visual (*Low Stock Alert*) pada dashboard Gudang dan Owner. | `[BUSINESS DECISION]` |
| **RB-INV-06** | Jika tanggal sekarang melampaui `expiredDateEpochMs`, sistem menandai produk sebagai kedaluwarsa dan memberikan peringatan pada dashboard manajerial. | `[BUSINESS DECISION]` |

---

## 4. BAGIAN C: TRANSAKSI PENJUALAN, DISKON, DAN KASIR (`RB-TRX`)

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-TRX-01** | Setiap transaksi penjualan wajib menghasilkan nomor unik transaksi (`transactionId`) dengan format standar: `TRX-{YYYYMMDD}-{CHANNEL}{COUNTER}` (contoh transaksi Web: `TRX-20261120-W0001`; transaksi Mobile: `TRX-20261120-0001`). Prefix channel mencegah bentrok ID saat kasir bekerja offline. | `[BUSINESS DECISION]` |
| **RB-TRX-02** | Rumus kalkulasi nilai penjualan:  
  1. $\text{Subtotal} = \sum (\text{unitPrice} \times \text{quantity})$  
  2. $\text{Diskon Promo} = \text{Kalkulasi promo aktif (diskon transaksi atau diskon item produk)}$  
  3. $\text{Diskon Anggota} = (\text{Subtotal} - \text{Diskon Promo}) \times \frac{\text{discountPercent}}{100}$ (jika pembeli terdaftar sebagai anggota aktif)  
  4. $\text{Dasar Pengenaan Pajak (DPP)} = \text{Subtotal} - (\text{Diskon Promo} + \text{Diskon Anggota})$  
  5. $\text{Pajak PPN} = \lfloor \text{DPP} \times \frac{\text{taxPercent}}{100} \rfloor$  
  6. $\text{Total Bayar} = \text{DPP} + \text{Pajak PPN}$ | `[SYSTEM & BUSINESS DECISION]` |
| **RB-TRX-03** | Transaksi kasir mendukung tiga metode pembayaran resmi: `TUNAI`, `TRANSFER`, dan `QRIS`. | `[SYSTEM]` |
| **RB-TRX-04** | Pada pembayaran `TUNAI`, jumlah bayar (`amountPaid`) harus lebih besar atau sama dengan `total`. Sistem otomatis menghitung kembalian: $\text{Kembalian} = \text{amountPaid} - \text{total}$. | `[SYSTEM]` |
| **RB-TRX-05** | Setiap penjualan yang berstatus `SUCCESS` secara otomatis memotong stok produk sejumlah kuantitas yang dibeli dan mencatat pergerakan stok bertipe `OUT`. | `[SYSTEM]` |
| **RB-TRX-06** | Kasir tidak dapat memproses checkout apabila kuantitas barang dalam keranjang melebihi stok fisik yang tersedia di sistem (*Insufficient Stock Prevention*). | `[BUSINESS DECISION]` |

---

## 5. BAGIAN D: PROMO, ANGGOTA KOPERASI, DAN SHU (`RB-MEM`)

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-MEM-01** | Anggota koperasi memiliki nomor anggota unik (`memberNo`), nama lengkap, nomor telepon, dan status keanggotaan aktif (`isActive = true`). | `[SYSTEM]` |
| **RB-MEM-02** | Promo diklasifikasikan menjadi dua tipe:  
  1. `transaksi`: Diskon persentase yang diterapkan ke total belanja dengan syarat minimal belanja (`min_purchase`).  
  2. `produk`: Diskon persentase khusus yang diterapkan ke item produk tertentu (`product_id`). | `[BUSINESS DECISION]` |
| **RB-MEM-03** | Promo hanya dapat digunakan jika waktu sekarang $\le$ `validUntilEpochMs` dan status promo `isActive = true`. | `[SYSTEM]` |
| **RB-MEM-04** | Sisa Hasil Usaha (SHU) koperasi dihitung dari persentase parameter SHU (`shuParameter`) terhadap akumulasi margin laba bersih koperasi pada periode tertentu, yang dialokasikan kembali secara proporsional kepada anggota koperasi berdasarkan total partisipasi belanjanya. | `[SYSTEM & BUSINESS DECISION]` |

---

## 6. BAGIAN E: SINKRONISASI OFFLINE-FIRST (MOBILE & WEB) (`RB-SYNC`)

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-SYNC-01** | Aplikasi mobile Android beroperasi secara *Offline-First* menggunakan basis data SQLite/Room lokal; kasir dapat melayani transaksi secara penuh meski koneksi internet terputus total. | `[BUSINESS DECISION]` |
| **RB-SYNC-02** | Seluruh data transaksi, mutasi stok, dan audit yang dibuat secara lokal ditandai dengan `isSynced = false`. Ketika perangkat mobile mendeteksi jaringan, antrean disinkronkan ke server web melalui REST API `/api/sync/*`. | `[BUSINESS DECISION]` |
| **RB-SYNC-03** | Waktu pencatatan diseragamkan menggunakan format **Epoch Unix dalam milidetik (`createdAtEpochMs`, `updatedAtEpochMs`)** berbasis UTC untuk mengeliminasi ketidakcocokan zona waktu antara gawai kasir dan server MySQL. | `[BUSINESS DECISION]` |
| **RB-SYNC-04** | **Kebijakan Resolusi Konflik (Conflict Resolution):**  
  - Untuk Transaksi Penjualan: Bersifat aditif (*Append-only*). Data penjualan dari kasir selalu diterima dan diintegrasikan berdasarkan keunikan `transactionId`.  
  - Untuk Mutasi Stok: Menggunakan perhitungan selisih kuantitas ($\Delta \text{qty}$), bukan *hard overwrite*, sehingga transaksi offline tidak menghapus penyesuaian stok yang telah dilakukan oleh petugas gudang.  
  - Untuk Master Data (Produk, Pengaturan, Anggota): Menggunakan prinsip *Last-Write-Wins* berbasis `updatedAtEpochMs`. | `[BUSINESS DECISION]` |
| **RB-SYNC-05** | Seluruh operasi sinkronisasi harus bersifat *Idempotent*: pengiriman ulang paket data yang sama akibat gangguan sinyal tidak boleh menduplikasi transaksi atau memotong stok dua kali. | `[BUSINESS DECISION]` |

---

## 7. BAGIAN F: JEJAK AUDIT & KEAMANAN SISTEM (`RB-SEC`)

| Kode Aturan | Pernyataan Aturan Bisnis | Sumber |
| :--- | :--- | :---: |
| **RB-SEC-01** | Setiap aksi perubahan kritis (tambah/ubah/hapus user, ubah profil koperasi, mutasi stok manual, ekspor data) wajib dicatat dalam tabel `audit_logs` yang memuat `userId`, `action`, `entity`, `entityId`, `detail`, dan `createdAtEpochMs`. | `[SYSTEM]` |
| **RB-SEC-02** | Log audit bersifat *Immutable* (tidak dapat diubah maupun dihapus melalui antarmuka web oleh role apa pun). | `[BUSINESS DECISION]` |
| **RB-SEC-03** | Seluruh sesi web dashboard dilindungi oleh session timeout (120 menit) dan proteksi CSRF (*Cross-Site Request Forgery*). | `[SYSTEM]` |
