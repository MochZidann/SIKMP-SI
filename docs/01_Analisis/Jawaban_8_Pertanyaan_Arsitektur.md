# JAWABAN 8 PERTANYAAN DESAIN & KEPUTUSAN ARSITEKTUR — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Jawaban Mendalam Atas 8 Pertanyaan Kunci Desain Sistem  
**Versi:** 2.0  
**Tanggal:** 20 November 2026  

---

## Pertanyaan 1: Mengapa Sistem Memerlukan Arsitektur Hybrid (Offline-First Android + Centralized Laravel Web) Alih-alih Murni Web?

### Keputusan Arsitektur
**Sistem wajib mengadopsi model hybrid: Android POS beroperasi secara *Offline-First*, terintegrasi dengan portal Web Laravel terpusat sebagai *Source of Truth*.**

### Rationale & Alasan Teknis
1. **Keandalan Koneksi di Pedesaan:** Koperasi Merah Putih berlokasi di wilayah pedesaan (Desa Jajar) di mana stabilitas koneksi internet seluler sering terganggu cuaca buruk atau pemadaman listrik berkala. Sistem POS berbasis murni web (cloud-only) akan langsung lumpuh total saat sinyal hilang, menyebabkan antrean warga terhenti dan transaksi gagal diproses.
2. **Latensi Kasir & Performa UI:** Transaksi kasir ritel menuntut waktu respons di bawah 200 milidetik per pemindaian barcode barang. Melakukan HTTP round-trip ke cloud untuk setiap item belanja menghasilkan latensi yang mengganggu operasional.
3. **Pemisahan Kebutuhan Komputasi:** Kasir dan staf gudang membutuhkan antarmuka yang cepat dan ramah sentuhan layar pada tablet Android, sedangkan Pengawas/Owner dan Administrator membutuhkan layar monitor lebar di Web untuk membaca tabel pivot laporan, grafik analitik, konfigurasi global, serta ekspor spreadsheet Excel dan PDF.

---

## Pertanyaan 2: Mengapa Sistem Menggunakan Epoch Milliseconds (`createdAtEpochMs`) Alih-alih Bergantung Penuh pada Datetime ISO?

### Keputusan Arsitektur
**Pencatatan waktu kejadian transaksi dan perubahan data wajib disimpan dalam bilangan bulat Epoch Unix dalam milidetik (`createdAtEpochMs`, `updatedAtEpochMs`), didampingi oleh kolom timestamp bawaan Laravel sebagai penunjang.**

### Rationale & Alasan Teknis
1. **Eliminasi Time-Zone Discrepancy:** Datetime string (`YYYY-MM-DD HH:MM:SS`) rentan terhadap ambiguitas zona waktu lokal antara gawai Android kasir (bisa WIB, WITA, WIT, atau pengaturan jam pengguna yang meleset) dengan server MySQL yang berjalan pada UTC.
2. **Kesesuaian dengan Bahasa Pemrograman Mobile:** Android Kotlin menggunakan `System.currentTimeMillis()` yang secara native bertipe data `Long` (64-bit integer). Mengirimkan angka mentah melalui JSON payload menghindari parsing string yang membebani CPU gawai mobile dan mencegah kegagalan format (*DateTimeParseException*).
3. **Presisi Sub-Detik:** Pada jam sibuk, beberapa transaksi penjualan dapat terjadi dalam detik yang sama. Presisi milidetik memastikan urutan transaksi (*ordering*) tetap deterministik saat penyusunan laporan keuangan.

---

## Pertanyaan 3: Bagaimana Mengatasi Masalah Foreign Key dan Auto-Increment ID Antara SQLite Mobile dan MySQL Server?

### Keputusan Arsitektur
**Sistem menggunakan kunci natural (*Natural Business Keys*) dan relasi lunak (*Soft References*) untuk data transaksional, dipadukan dengan pemisahan prefix penomoran.**

### Rationale & Alasan Teknis
1. Jika kasir Android menghasilkan transaksi saat offline, gawai tidak dapat meminta ID auto-increment dari server MySQL. Jika gawai menggunakan ID integer lokal (misal: ID = 1), ID tersebut dipastikan bertabrakan (*primary key collision*) dengan transaksi kasir lain saat di-push ke server.
2. **Solusi:**
   - Transaksi menggunakan nomor unik transaksi string terdesentralisasi: `TRX-{YYYYMMDD}-{DEVICE_COUNTER}`.
   - Master data produk diidentifikasi oleh `barcode` (atau nama unik).
   - Anggota diidentifikasi oleh `memberNo` yang unik secara nasional/koperasi.
   - Kolom `cashierId`, `userId`, dan `productId` pada tabel transaksi dan mutasi stok diizinkan menyimpan referensi lunak (*soft relationship*) yang divalidasi oleh layer logika aplikasi saat sinkronisasi, bukan melalui *hard database foreign key constraint* yang kaku yang dapat menggagalkan transaksi offline.

---

## Pertanyaan 4: Apakah Mutasi Stok Boleh Langsung Mengubah Kolom Stok Produk, atau Wajib Melalui Event Sourcing (Tabel Mutasi)?

### Keputusan Arsitektur
**Angka stok tidak boleh diubah secara langsung tanpa rekaman jejak mutasi. Setiap perubahan stok wajib menghasilkan entitas `StockMovement` bertipe `IN`, `OUT`, atau `ADJUSTMENT`.**

### Rationale & Alasan Teknis
1. **Pencegahan Masalah Lost Update:** Jika Kasir A menjual 2 unit secara offline (mengurangi stok lokal dari 10 menjadi 8) dan Admin Gudang di web memasukkan 20 unit barang baru (menaikkan stok server dari 10 menjadi 30), maka pengiriman angka mentah "8" dari kasir ke server akan menghapus data 20 unit barang masuk tersebut.
2. **Delta Reconciliation:** Dengan mencatat mutasi $\Delta \text{qty} = -2$, server dapat menghitung stok terkini secara akurat: $30 + (-2) = 28$.
3. **Akuntabilitas & Audit Trail:** Pengawas koperasi dapat menelusuri secara historis setiap butir barang: siapa yang memasukkan barang, kapan barang terjual pada transaksi mana, dan siapa staf yang melakukan penyesuaian jika terjadi selisih stok opname fisik.

---

## Pertanyaan 5: Bagaimana Pembagian Peran dan Batasan Hak Akses (RBAC) Dirancang Agar Tidak Membingungkan Pengguna?

### Keputusan Arsitektur
**Sistem membagi tugas secara tegas ke dalam 4 Peran Operasional dengan kontrol akses berbasis middleware `CheckRole` di Web dan pembatasan UI berbasis izin di Mobile.**

```
+-----------------------------------------------------------------------------------+
|                            ROLE-BASED ACCESS CONTROL (RBAC)                       |
+-----------------------------------------------------------------------------------+
| Role             | Platform Fokus | Tanggung Jawab Utama                          |
+------------------+----------------+-----------------------------------------------+
| ADMIN_SISTEM     | Web Portal     | Akun staf, anggota, promo, profil koperasi,   |
|                  |                | audit logs, backup & restore database         |
| ADMIN_GUDANG     | Web & Android  | Master produk, kategori, stock in, adjustment |
| KASIR            | Android (POS)  | Scan barcode, transaksi belanja, cetak struk  |
| OWNER_PENGAWAS   | Web Portal     | Dashboard omzet, margin laba, SHU, ekspor lap |
+------------------+----------------+-----------------------------------------------+
```

### Rationale & Alasan Teknis
1. Kasir tidak memerlukan menu konfigurasi sistem atau penghapusan data master, sehingga antarmuka kasir dibuat sesederhana mungkin hanya berfokus pada kecepatan transaksi.
2. Owner koperasi tidak perlu dibebani teknis pemindaian barang atau entri gudang; fokusnya adalah pemantauan makro bisnis dan pembuatan keputusan strategis berdasarkan laporan analitik yang disajikan.

---

## Pertanyaan 6: Bagaimana Mekanisme Perhitungan SHU (Sisa Hasil Usaha), Diskon Anggota, dan Pajak Dirancang Secara Deterministik?

### Keputusan Arsitektur
**Logika komputasi finansial disatukan pada layer controller dan service dengan presisi integer pembulatan ke bawah (*floor rounding*) untuk menghindari ketidaksinkronan angka desimal (*floating point rounding errors*).**

### Rationale & Alasan Teknis
1. Nilai mata uang Rupiah tidak mengenal pecahan sen dalam transaksi tunai operasional koperasi. Oleh karena itu, seluruh nilai finansial pada basis data disimpan sebagai bilangan bulat (`BigInt`), dan pembulatan pajak menggunakan $\lfloor \text{DPP} \times \frac{\text{tax}}{100} \rfloor$.
2. **Urutan Diskon Terpadu:** Diskon promo dihitung terlebih dahulu dari subtotal kotor. Diskon keanggotaan koperasi dihitung dari sisa setelah promo. Nilai kena pajak (DPP) dihitung setelah seluruh diskon dipotong, memastikan koperasi dan konsumen tidak membayar pajak atas nilai yang didiskonkan.
3. **Parameter SHU:** Disimpan pada tabel `settings` (`shuParameter`), memungkinkan pengurus koperasi menyesuaikan persentase alokasi SHU setiap tahun sesuai hasil Rapat Anggota Tahunan (RAT) tanpa mengubah kode sumber aplikasi.

---

## Pertanyaan 7: Bagaimana Menjamin Idempotensi Endpoint API Sinkronisasi Saat Terjadi Gangguan Jaringan?

### Keputusan Arsitektur
**Seluruh endpoint PUSH (`/api/sync/*`) mengimplementasikan prinsip Idempotent Upsert berbasis kunci unik alami (`transactionId`, `barcode`, `code`, `memberNo`).**

### Rationale & Alasan Teknis
1. Pada koneksi nirkabel yang tidak stabil, skenario *network timeout* sering terjadi saat payload sudah tersimpan di server namun sinyal terputus sebelum respons HTTP 200 sampai ke ponsel.
2. Ketika gawai mencoba mengirim ulang (*retry*):
   - Server tidak mengeksekusi perintah `INSERT` mentah yang akan menghasilkan galat `1062 Duplicate entry`.
   - Server memanfaatkan `updateOrCreate` atau pemeriksaan keunikan terlebih dahulu.
   - Jika `transactionId` telah ada, server mengembalikan status sukses dan melewati pemotongan stok berulang.

---

## Pertanyaan 8: Bagaimana Menangani Transaksi QRIS yang Terputus Tanpa Callback Webhook Langsung?

### Keputusan Arsitektur
**Sistem menerapkan model QRIS Statis Terverifikasi Kasir sebagai moda utama saat ini, dengan jalur arsitektur terbuka (*Extensibility Point*) untuk integrasi QRIS Dinamis API pada fase berikutnya.**

### Rationale & Alasan Teknis
1. Bagi banyak unit koperasi desa, biaya langganan dan integrasi gateway pembayaran per-transaksi (MDR fee) merupakan beban operasional tambahan. QRIS statis merchant koperasi yang dicetak atau ditampilkan di layar kasir bebas biaya transaksi bagi nominal mikro.
2. **Mekanisme Verifikasi:** Kasir mengonfirmasi masuknya dana melalui mutasi rekening atau notifikasi bank di gawai toko sebelum menekan tombol "Konfirmasi Lunas" pada POS.
3. **Jalur Ekstensi:** Struktur tabel `sales` telah menyiapkan kolom `paymentMethod = 'QRIS'`, status transaksi, dan `transactionId` yang siap menerima webhook callback saat API Midtrans/Xendit diaktifkan di masa depan tanpa mengubah skema tabel database.
