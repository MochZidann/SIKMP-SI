# LOG KEPUTUSAN ARSITEKTUR (ARCHITECTURE DECISION LOG) — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Architecture Decision Records (ADR)  
**Versi:** 2.0  
**Tanggal:** 20 November 2026  

---

## DAFTAR ARCHITECTURE DECISION RECORDS (ADR)

### ADR-001: Penerapan Arsitektur Hybrid Offline-First untuk Kasir Mobile POS
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Lokasi Koperasi di Desa Jajar rawan mengalami pemadaman sinyal internet seluler.
- **Keputusan:** Menggunakan basis data lokal (SQLite/Room) pada gawai Android kasir untuk menyimpan transaksi lokal, yang disinkronkan ke server web Laravel MySQL sentral saat koneksi tersedia.
- **Konsekuensi Positif:** Kasir tetap dapat bertransaksi tanpa koneksi internet; latensi barcode scan instan.
- **Konsekuensi Negatif:** Diperlukan logika sinkronisasi data dua arah dan penanganan resolusi konflik.

---

### ADR-002: Standarisasi Waktu Menggunakan Epoch Milliseconds (`createdAtEpochMs`)
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Perbedaan penafsiran format tanggal datetime ISO string antara Kotlin Android dan PHP Laravel/MySQL sering menimbulkan galat pergeseran jam (*time-zone drift*).
- **Keputusan:** Menstandarkan atribut waktu transaksi dan entitas menggunakan bilangan bulat 64-bit BigInt Epoch UTC dalam milidetik.
- **Konsekuensi Positif:** Urutan transaksi absolut; serialisasi JSON lebih ringan dan bebas galat parsing.
- **Konsekuensi Negatif:** Diperlukan helper Carbon untuk konversi ke format tampilan kalender manusia di antarmuka web.

---

### ADR-003: Model Mutasi Stok Berbasis Event Sourcing (Delta Reconciliations)
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Menghindari masalah hilangnya pembaruan (*Lost Update Problem*) jika kasir menjual barang saat offline bersamaan dengan pencatatan pasokan barang masuk oleh staf gudang.
- **Keputusan:** Seluruh perubahan stok wajib menghasilkan rekaman `StockMovement` dengan nilai selisih kuantitas ($\Delta \text{qty}$).
- **Konsekuensi Positif:** Server dapat merekonsiliasi stok secara matematis: $\text{Stok Baru} = \text{Stok Server} + \Delta \text{qty}$.
- **Konsekuensi Negatif:** Tabel `stock_movements` bertambah seiring waktu, memerlukan pengindeksan `createdAtEpochMs`.

---

### ADR-004: Penomoran Transaksi Desentralisasi dengan Channel Prefix (`TRX-YYYYMMDD-WXXXX`)
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Gawai offline tidak dapat meminta nomor urut auto-increment dari database server sentral saat bertransaksi.
- **Keputusan:** Penomoran transaksi kasir menggunakan format gabungan tanggal dan prefix kanal operasional (`-W` untuk Web, `-M` untuk Mobile) diikuti urutan harian.
- **Konsekuensi Positif:** Nol probabilitas tabrakan kunci unik `transactionId` di database.
- **Konsekuensi Negatif:** Diperlukan penyesuaian asersi pengujian unit agar konsisten dengan standar penomoran resmi.

---

### ADR-005: Optimasi Bootstrap Konsol dengan Kondisional `runningInConsole()`
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Perintah CLI artisan dan PHPUnit mengalami freeze 15-18 detik di Windows akibat panggilan helper `request()->getHost()` pada `AppServiceProvider::boot()`.
- **Keputusan:** Membungkus logika pemaksaan skema HTTPS dengan guard `if (! $this->app->runningInConsole())`.
- **Konsekuensi Positif:** Kecepatan bootstrap konsol meningkat lebih dari 15x lipat (dari 15.750 ms menjadi 998 ms).
- **Konsekuensi Negatif:** Tidak ada.

---

### ADR-006: Pemisahan Relasi Kategori Produk (3NF) dengan Fallback String
- **Status:** Diterima & Diimplementasikan (Accepted)
- **Konteks:** Skema awal menggunakan kolom string `category`, sementara kebutuhan 3NF membutuhkan tabel `categories` tersendiri.
- **Keputusan:** Menyediakan foreign key `category_id` berelasi ke `categories.id` (`ON DELETE SET NULL`) sembari mempertahankan kolom `category` sebagai snapshot nama untuk kompatibilitas gawai versi lama.
- **Konsekuensi Positif:** Skema memenuhi standar 3NF tanpa merusak aplikasi kasir yang telah terinstal.
- **Konsekuensi Negatif:** Memerlukan sinkronisasi nilai string kategori saat pembaruan master produk.
