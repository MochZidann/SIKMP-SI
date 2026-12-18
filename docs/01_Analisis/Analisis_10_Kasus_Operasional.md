# ANALISIS 10 KASUS OPERASIONAL & PENANGANAN EDGE CASES — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Analisis Skenario Kasus Batas (Edge Cases) & Resolusi Logika Domain  
**Versi:** 2.0  
**Tanggal:** 20 November 2026  

---

## Format Analisis

Setiap kasus dianalisis secara terstruktur dengan format:
- **Masalah:** Deskripsi skenario nyata atau kendala operasional yang terjadi.
- **Aturan yang Berlaku:** Aturan bisnis relevan dari `Aturan_Bisnis.md`.
- **Tindakan Sistem:** Alur komputasi dan penanganan teknis yang dieksekusi sistem.
- **Perubahan Status:** Perubahan status entitas sebelum dan sesudah kejadian.
- **Hasil Akhir:** Kondisi konsistensi data setelah penanganan selesai.

---

## Kasus 1: Penjualan Offline Saat Koneksi Internet Terputus Total

### Masalah
Koneksi internet di toko koperasi terputus saat jam sibuk belanja. Kasir Android POS harus tetap melayani antrean transaksi pembelian warga tanpa hambatan.

### Aturan yang Berlaku
- **RB-SYNC-01:** Aplikasi mobile beroperasi penuh secara *Offline-First* dengan SQLite/Room lokal.
- **RB-TRX-01:** Nomor transaksi di-generate secara lokal dengan format `TRX-{YYYYMMDD}-{COUNTER}`.
- **RB-SYNC-02:** Data transaksi lokal disimpan dengan bendera status `isSynced = false`.

### Tindakan Sistem
1. Kasir memindai barcode produk; data dibaca dari basis data SQLite internal gawai.
2. Sistem menghitung subtotal, diskon anggota, pajak, dan total bayar.
3. Kasir menerima pembayaran tunai dan menyelesaikan transaksi.
4. Sistem memotong stok lokal di SQLite gawai, menyimpan rincian ke tabel `sales` dan `sale_items` dengan `isSynced = 0`.
5. Transaksi dicetak ke printer termal via Bluetooth.
6. Worker background di Android secara otomatis menunggu kembalinya sinyal internet untuk melakukan *batch push* ke endpoint `/api/sync/sales`.

### Perubahan Status
| Objek / Entitas | Status Sebelum | Status Sesudah |
| :--- | :--- | :--- |
| Sale (SQLite Lokal) | - | `status = SUCCESS`, `isSynced = 0` |
| Stok Produk Lokal | 100 unit | 98 unit |
| Sale (MySQL Server) | Belum ada | Menunggu sinkronisasi |

### Hasil Akhir
Transaksi penjualan selesai dalam 2 detik tanpa ketergantungan jaringan. Setelah koneksi pulih, sistem server menerima dan menyimpan transaksi tanpa ada data yang hilang.

---

## Kasus 2: Konflik Pembaruan Stok Bersamaan (Kasir POS Offline vs Admin Gudang Web)

### Masalah
Kasir menjual 5 unit Beras Rojolele secara offline di aplikasi mobile. Pada saat yang sama, Admin Gudang di Web Portal melakukan penerimaan barang masuk (*Stock In*) sebanyak 50 unit Beras Rojolele. Jika sinkronisasi hanya menimpa angka akhir stok (*hard overwrite*), salah satu perubahan akan hilang (*Lost Update Problem*).

### Aturan yang Berlaku
- **RB-INV-03:** Perubahan stok wajib berbasis pencatatan mutasi (`StockMovement`), bukan manipulasi langsung.
- **RB-SYNC-04:** Kebijakan resolusi konflik mutasi stok menggunakan penjumlahan delta ($\Delta \text{qty}$).

### Tindakan Sistem
1. Kondisi awal di server MySQL: Stok Beras Rojolele = 20 unit.
2. Admin Gudang mencatat *Stock In* 50 unit di Web Portal:
   - Tercatat `StockMovement` bertipe `IN`, `quantityDelta = +50`.
   - Stok di server menjadi: $20 + 50 = 70$ unit.
3. Kasir menjual 5 unit secara offline di mobile:
   - SQLite gawai mencatat `StockMovement` bertipe `OUT`, `quantityDelta = -5`.
4. Saat gawai online dan mengirim mutasi stok ke server via `/api/sync/stock-movements`:
   - Endpoint backend membaca mutasi dengan `quantityDelta = -5`.
   - Backend menambahkan record `StockMovement` baru dan menghitung stok akhir: $\text{Stok Akhir} = 70 + (-5) = 65$ unit.

### Perubahan Status
| Entitas | Stok Sebelum Sync | Mutasi Diproses | Stok Setelah Sync |
| :--- | :--- | :--- | :--- |
| Server MySQL `products` | 70 unit | `StockMovement` ($\Delta = -5$) | 65 unit |
| Mobile SQLite `products` | 15 unit (dari baseline 20) | Menerima data produk terkini | 65 unit |

### Hasil Akhir
Konsistensi data terjamin secara matematis. Tidak ada pembaruan stok yang hilang berkat arsitektur mutasi berbasis delta event.

---

## Kasus 3: Transaksi Kasir Menggunakan Kombinasi Promo Kupon & Diskon Anggota

### Masalah
Seorang pembeli yang terdaftar sebagai anggota koperasi berbelanja barang senilai Rp 100.000 dan menggunakan kode promo `PROMOHEMAT` (diskon 10% minimal belanja Rp 50.000). Kasir membutuhkan kepastian urutan perhitungan diskon agar tidak terjadi kerugian koperasi.

### Aturan yang Berlaku
- **RB-TRX-02:** Rumus kalkulasi nilai penjualan dan urutan pemotongan diskon.
- **RB-MEM-01:** Pembeli terverifikasi memiliki nomor anggota aktif.
- **RB-MEM-03:** Kode promo masih berlaku dan berstatus aktif.

### Tindakan Sistem
1. Kasir memasukkan nomor anggota: sistem menampilkan identitas anggota aktif (diskon default 5%).
2. Kasir menginput kupon `PROMOHEMAT`: sistem memverifikasi bahwa subtotal Rp 100.000 $\ge$ Rp 50.000 (`min_purchase`) dan tanggal valid.
3. Sistem menghitung secara bertingkat:
   - $\text{Subtotal} = \text{Rp } 100.000$
   - $\text{Diskon Promo (10%)} = 10\% \times 100.000 = \text{Rp } 10.000$
   - $\text{Sisa setelah Promo} = 100.000 - 10.000 = \text{Rp } 90.000$
   - $\text{Diskon Anggota (5%)} = 5\% \times 90.000 = \text{Rp } 4.500$
   - $\text{Total Diskon} = 10.000 + 4.500 = \text{Rp } 14.500$
   - $\text{DPP} = 100.000 - 14.500 = \text{Rp } 85.500$
   - $\text{PPN (11%)} = \lfloor 85.500 \times 11\% \rfloor = \text{Rp } 9.405$
   - $\text{Total Akhir} = 85.500 + 9.405 = \text{Rp } 94.905$

### Perubahan Status
| Objek | Nilai Awal | Nilai Akhir |
| :--- | :--- | :--- |
| `Sale.subtotal` | - | 100000 |
| `Sale.discount` | - | 14500 |
| `Sale.tax` | - | 9405 |
| `Sale.total` | - | 94905 |

### Hasil Akhir
Perhitungan transparan, presisi, dan sesuai aturan bisnis perkoperasian.

---

## Kasus 4: Transaksi Kasir Menggunakan Promo Khusus Produk Tertentu

### Masalah
Koperasi mengadakan promo diskon 20% khusus untuk produk Susu UHT (ID: 15), bukan diskon untuk seluruh keranjang belanja.

### Aturan yang Berlaku
- **RB-MEM-02:** Promo bertipe `produk` hanya memotong harga item produk terkait yang sesuai dengan `product_id`.

### Tindakan Sistem
1. Kasir memasukkan produk Susu UHT (Rp 20.000, 2 unit = Rp 40.000) dan Roti (Rp 15.000, 1 unit = Rp 15.000). Total subtotal = Rp 55.000.
2. Kasir menerapkan kode promo bertipe `produk` dengan `product_id = 15` dan `discountPercent = 20`.
3. Sistem memeriksa isi keranjang:
   - Susu UHT memenuhi syarat: diskon = $20\% \times 40.000 = \text{Rp } 8.000$.
   - Roti tidak mendapat potongan harga promo.
4. Total potongan promo dicatat sebesar Rp 8.000.

### Hasil Akhir
Diskon hanya diterapkan secara selektif ke produk yang ditentukan tanpa mendiskon item lain di luar ketentuan promo.

---

## Kasus 5: Pembayaran via QRIS Dinamis dan Penanganan Timeout Jaringan

### Masalah
Kasir memilih metode pembayaran `QRIS`. Kode QR ditampilkan pada layar kasir, pembeli melakukan scan melalui aplikasi m-banking, namun sinyal internet mengalami gangguan sesaat sehingga callback webhook tertunda.

### Aturan yang Berlaku
- **RB-TRX-03:** Metode pembayaran QRIS didukung oleh sistem.
- **User Requirements (Gap):** Implementasi eksisting menggunakan verifikasi konfirmasi manual oleh kasir; rancangan usulan menggunakan webhook payment gateway dengan mekanisme *polling fallback*.

### Tindakan Sistem
1. Sistem menghasilkan payload QRIS berbasis string QRIS koperasi atau API gateway.
2. Kasir menampilkan QRIS kepada pelanggan.
3. Kasir memverifikasi notifikasi masuk pada mutasi rekening / aplikasi bank gawai koperasi.
4. Kasir menekan tombol "Konfirmasi Lunas" pada antarmuka POS.
5. Transaksi disahkan dengan status `SUCCESS` dan metode pembayaran `QRIS`.
6. Struk transaksi mencantumkan stempel "LUNAS - QRIS".

### Hasil Akhir
Transaksi tetap dapat diselesaikan dengan aman dan akuntabel tanpa membiarkan pelanggan tertahan di meja kasir.

---

## Kasus 6: Penyesuaian Stok Fisik vs Sistem (Stock Opname Defisit / Surplus)

### Masalah
Saat audit berkala (stock opname), Admin Gudang menemukan bahwa fisik Minyak Goreng tersisa 45 botol, sedangkan di sistem tercatat 50 botol (selisih defisit 5 botol akibat kebocoran kemasan).

### Aturan yang Berlaku
- **RB-INV-03 & RB-INV-04:** Penyesuaian stok opname wajib dicatat sebagai `StockMovement` tipe `ADJUSTMENT` dengan alasan tertulis.

### Tindakan Sistem
1. Admin Gudang membuka menu *Manajemen Stok* di Web Portal dan memilih aksi *Adjust Stok*.
2. Memasukkan kuantitas penyesuaian: `-5` dan catatan: *"Defisit 5 botol bocor saat penataan rak"*.
3. Sistem memvalidasi bahwa stok baru tidak bernilai negatif ($50 - 5 = 45 \ge 0$).
4. Sistem mengeksekusi *DB Transaction*:
   - Mengubah `stock` pada tabel `products` menjadi 45.
   - Menyisipkan rekaman pada `stock_movements`: `quantityDelta = -5`, `type = ADJUSTMENT`, `userId = [ID Admin]`, `note = "Defisit 5 botol..."`.
   - Mencatat rekaman ke tabel `audit_logs`.

### Hasil Akhir
Stok sistem kembali sinkron dengan stok fisik, disertai jejak audit yang dapat dipertanggungjawabkan kepada pengawas koperasi.

---

## Kasus 7: Peringatan Stok Menipis (*Low Stock*) dan Produk Mendekati Kedaluwarsa

### Masalah
Sebuah produk makanan ringan memiliki stok tersisa 3 unit (di bawah batas minimum 10 unit), dan tanggal kedaluwarsa jatuh tempo dalam 3 hari ke depan.

### Aturan yang Berlaku
- **RB-INV-05:** Indikator visual peringatan stok menipis wajib tampil jika stok $\le$ `minimumStock`.
- **RB-INV-06:** Peringatan kedaluwarsa jika tanggal saat ini mendekati `expiredDateEpochMs`.

### Tindakan Sistem
1. Dashboard Gudang dan Owner mengeksekusi query peringatan persediaan:
   - `SELECT * FROM products WHERE stock <= minimumStock;`
   - `SELECT * FROM products WHERE expiredDateEpochMs <= :thresholdMs;`
2. Sistem merender kartu statistik dengan badge peringatan merah (*Danger*) dan oranye (*Warning*).
3. Admin Gudang dapat langsung mengklik tombol "Reorder / Stock In" untuk merencanakan pengadaan ke supplier.

### Hasil Akhir
Pengurus koperasi dapat melakukan tindakan preventif sebelum terjadi kehabisan barang (*stockout*) atau kerugian akibat produk kedaluwarsa.

---

## Kasus 8: Pembatalan / Void Transaksi Kasir Sebelum dan Sesudah Sinkronisasi

### Masalah
Pelanggan membatalkan transaksi tepat setelah struk dicetak karena lupa membawa uang tunai. Kasir perlu membatalkan transaksi tersebut agar stok dikembalikan.

### Aturan yang Berlaku
- **RB-INV-04:** Pembatalan penjualan mengembalikan stok barang via `StockMovement` bertipe `IN`.
- **RB-SEC-01:** Setiap pembatalan transaksi wajib tercatat dalam log audit.

### Tindakan Sistem
1. Jika pembatalan dilakukan sebelum sinkronisasi:
   - Kasir memilih transaksi pada menu Riwayat dan menekan tombol *Void / Batalkan*.
   - Status transaksi diubah menjadi `CANCELLED`.
   - Sistem menambah stok barang yang batal dibeli kembali ke stok lokal.
   - Tercatat `StockMovement` tipe `IN` dengan catatan *"Void TRX-xxx"*.
2. Saat sinkronisasi berjalan, server menerima status pembatalan dan memperbarui data di MySQL sentral.

### Hasil Akhir
Stok barang kembali utuh dan laporan penjualan mencerminkan transaksi batal tanpa merusak pembukuan kas.

---

## Kasus 9: Pengiriman Ulang Sinkronisasi Akibat Koneksi Terputus di Tengah Jalan (Idempotency)

### Masalah
Aplikasi mobile mengirim 10 transaksi penjualan ke server web. Server telah berhasil menyimpan 10 transaksi tersebut, namun respons HTTP `200 OK` gagal diterima oleh aplikasi mobile akibat gangguan sinyal mendadak. Aplikasi mobile menganggap pengiriman gagal dan mencoba mengirim ulang 10 transaksi yang sama (*Retry Sync*).

### Aturan yang Berlaku
- **RB-SYNC-05:** Seluruh endpoint sinkronisasi wajib bersifat *Idempotent*.
- **Keunikan `transactionId`:** Kolom `transactionId` di tabel `sales` memiliki konstrain `UNIQUE`.

### Tindakan Sistem
1. Server menerima payload transaksi penjualan kedua kalinya dari mobile.
2. Saat iterasi pemrosesan, backend mendeteksi bahwa `transactionId` (misal `TRX-20261120-0005`) telah terdaftar di database MySQL.
3. Alih-alih melakukan *insert duplicate* atau melempar fatal error:
   - Backend melakukan `updateOrCreate` berbasis `transactionId`.
   - Mengabaikan pemotongan stok berulang karena mutasi stok telah tercatat pada pengiriman pertama.
4. Server mengembalikan respons sukses HTTP `200` dengan daftar ID yang berhasil diselaraskan.

### Hasil Akhir
Tidak terjadi duplikasi data penjualan maupun penggandaan potongan stok. Integritas saldo dan persediaan tetap akurat 100%.

---

## Kasus 10: Penggantian Kata Sandi Paksa (*Force Password Reset*) dan Nonaktif Pengguna

### Masalah
Seorang kasir baru didaftarkan oleh Admin Sistem dengan kata sandi bawaan *default*. Untuk keamanan operasional kas, kasir tersebut tidak boleh menggunakan kata sandi default untuk bertransaksi harian.

### Aturan yang Berlaku
- **RB-ACT-06 & RB-ACT-07:** Penanganan pengguna baru dengan status `needsPasswordReset = true`.

### Tindakan Sistem
1. Admin Sistem membuat akun kasir baru: sistem mengaktifkan bendera `needsPasswordReset = 1`.
2. Kasir login pertama kali dengan username dan kata sandi sementara.
3. Sistem mendeteksi `needsPasswordReset == 1`:
   - Mengarahkan paksa pengguna ke halaman formulir ubah kata sandi (`/reset-password`).
   - Memblokir akses ke rute dashboard lain menggunakan middleware `CheckRole`.
4. Kasir memasukkan kata sandi baru yang aman (minimal 6 karakter).
5. Sistem mengenkripsi kata sandi baru dengan Bcrypt, memperbarui `passwordHash`, dan mengubah `needsPasswordReset = 0`.
6. Sesi diperbarui dan kasir diarahkan ke antarmuka POS.

### Hasil Akhir
Kepatuhan keamanan terpenuhi secara sistemik; tidak ada staf yang beroperasi dengan kredensial default yang rentan.
