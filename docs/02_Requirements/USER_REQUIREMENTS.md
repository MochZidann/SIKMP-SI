# User Requirements

Dokumen ini berisi analisis mendalam dan spesifikasi kebutuhan pengguna (User Requirements) berdasarkan hasil perbandingan antara implementasi source code (*Existing System*) dengan rancangan arsitektur yang diusulkan (*Proposed System*).

---

## 1. System Overview
Sistem POS Koperasi Merah Putih dirancang untuk menangani transaksi penjualan secara offline/online di Android dan menyediakan laporan secara terpusat melalui Web (Laravel).

## 2. System Scope
Ruang lingkup analisis mencakup:
- Transaksi (Kasir)
- Inventaris (Karyawan/Petugas)
- Pelaporan (Owner)
- Integrasi Pembayaran (Payment Gateway)
- Notifikasi (FCM & WhatsApp)

---

## 3. Actors & Roles

Berdasarkan rancangan *Proposed*, terdapat **6 Aktor** (3 Internal, 3 Eksternal).

### Internal / User Actors (3)
1. **Kasir** (Platform utama: Android)
   Fokus: transaksi penjualan, cart, pembayaran, riwayat transaksi, struk.
2. **Karyawan/Petugas** (Platform utama: Android)
   Fokus: produk, stok, barang masuk/keluar, mutasi stok.
3. **Owner** (Platform utama: Web)
   Fokus: dashboard, monitoring, laporan penjualan, laporan transaksi, laporan stok.

*(Catatan Analisis: Secara UML, **Pembeli** tidak didefinisikan sebagai aktor sistem POS karena pembeli hanya berinteraksi dengan aplikasi bank/e-wallet milik mereka sendiri untuk memindai QRIS, dan tidak memiliki akses atau interaksi langsung dengan batasan (boundary) sistem POS).*

### External Actors (3)
1. **Payment Gateway**
   Menerima request pembayaran, menyediakan QRIS, dan mengirim status pembayaran melalui webhook.
2. **WhatsApp Gateway**
   Mengirim struk/notifikasi kepada pelanggan.
3. **Firebase Cloud Messaging (FCM)**
   Mengirim push notification ke aplikasi Android.

---

## 4. Platform Distribution

Analisis pembagian fungsi lintas platform (*Before vs After*).

```text
Existing System (FACT):
Saat ini source code menunjukkan semua role memiliki rute/UI di KEDUA platform:
- Android: Terdapat Kasir, Admin Gudang (Karyawan), Admin Sistem, dan Owner (OwnerDashboardFragment.kt).
- Web: Terdapat rute Kasir, Gudang, Admin, dan Owner.

Proposed System:
Pemisahan platform yang lebih tegas untuk efisiensi dan keamanan.
- Kasir & Karyawan → Fokus hanya di Android POS.
- Owner → Fokus hanya di Web Portal.
- (Admin Sistem → Diusulkan dihapus dari role operasional harian atau digabung fungsinya ke Owner/Karyawan jika hanya 3 role utama yang digunakan).

Reason:
Kasir tidak membutuhkan akses web dashboard, dan Owner tidak perlu menginstal aplikasi Android POS hanya untuk melihat laporan.
```

---

## 5. Existing System (FACT)

Identifikasi kondisi aktual sistem berdasarkan repository Android (`SIKMP.git`) dan Backend (`api-koperasi.git`):

- **Teknologi**: Kotlin (Android) offline-first dengan SQLite. Backend Laravel 11 dengan MySQL.
- **Role/Auth**: 4 Role tersedia di database dan aplikasi (Admin Sistem, Kasir, Admin Gudang, Owner).
- **Transaksi**: Tersedia fungsi memasukkan barang ke *cart*, menghitung total, dan memilih metode bayar (Tunai, Transfer, QRIS).
- **Pembayaran QRIS**: Dibangun menggunakan modifikasi statis string QRIS di sisi *client* (Android `PaymentFragment.kt`). **Tidak ada** pemanggilan API eksternal Payment Gateway. Kasir menekan "Konfirmasi" secara manual.
- **Webhook**: Tidak ada *endpoint* webhook di backend Laravel untuk menerima callback pembayaran.
- **Produk & Stok**: CRUD produk, kategori, dan pencatatan riwayat stok tersedia di Android dan di-sinkronkan ke Web.
- **Laporan**: Laporan penjualan dan mutasi stok tersedia di Web untuk Owner.

---

## 6. User Requirements

Identifikasi kebutuhan pengguna berdasarkan *gap* antara kondisi saat ini dan rancangan.

### Kasir (Android)
| ID | Actor | Requirement | Platform | Status | Priority |
| -- | ----- | ----------- | -------- | ------ | -------- |
| UR-KSR-001 | Kasir | Melakukan login ke sistem POS. | Android | **FACT** | P0 |
| UR-KSR-002 | Kasir | Melihat dan mencari produk. | Android | **FACT** | P0 |
| UR-KSR-003 | Kasir | Mengelola cart dan menghitung total harga. | Android | **FACT** | P0 |
| UR-KSR-004 | Kasir | Memilih metode pembayaran (Tunai/QRIS). | Android | **FACT** | P0 |
| UR-KSR-005 | Kasir | Melakukan pembayaran QRIS statis lokal. | Android | **PARTIAL** | P1 |
| UR-KSR-006 | Kasir | Melakukan pembayaran QRIS Dinamis API. | Android | **PROPOSED** | P1 |
| UR-KSR-007 | Kasir | Melihat status pembayaran sukses via webhook. | Android | **PROPOSED** | P1 |
| UR-KSR-008 | Kasir | Menyelesaikan transaksi dan mencetak struk fisik. | Android | **FACT** | P0 |
| UR-KSR-009 | Kasir | Melihat riwayat transaksi mandiri. | Android | **FACT** | P2 |

> **Analisis Kasir**: 
> - **FACT**: Kasir dapat memproses transaksi hingga selesai dan mencetak struk Bluetooth.
> - **GAP**: QRIS di-generate secara modifikasi teks di Android tanpa integrasi bank. Status lunas ditekan manual oleh kasir.
> - **PROPOSED**: Integrasi Payment Gateway API agar QRIS tercatat di bank, dan status lunas berjalan otomatis.

### Karyawan / Petugas (Android)
| ID | Actor | Requirement | Platform | Status | Priority |
| -- | ----- | ----------- | -------- | ------ | -------- |
| UR-KRY-001 | Karyawan | Melakukan login ke sistem POS. | Android | **FACT** | P0 |
| UR-KRY-002 | Karyawan | Melihat master data produk. | Android | **FACT** | P0 |
| UR-KRY-003 | Karyawan | Mengelola stok (barang masuk/keluar). | Android | **FACT** | P0 |
| UR-KRY-004 | Karyawan | Melihat informasi dan riwayat stok. | Android | **FACT** | P0 |

> **Analisis Karyawan**: 
> - **FACT**: Modul Admin Gudang (Karyawan) di Android sudah lengkap (CRUD Produk, Mutasi Stok).
> - **GAP**: Pencatatan stok masih bergantung pada sinkronisasi offline-ke-online.
> - **PROPOSED**: Tidak ada perubahan mayor yang dibutuhkan. Modul sudah stabil.

### Owner (Web)
| ID | Actor | Requirement | Platform | Status | Priority |
| -- | ----- | ----------- | -------- | ------ | -------- |
| UR-OWN-001 | Owner | Melakukan login ke Web Portal. | Web | **FACT** | P0 |
| UR-OWN-002 | Owner | Melihat dashboard rekap/performa toko. | Web | **FACT** | P0 |
| UR-OWN-003 | Owner | Melihat laporan penjualan & transaksi. | Web | **FACT** | P0 |
| UR-OWN-004 | Owner | Melihat laporan informasi stok. | Web | **FACT** | P0 |

> **Analisis Owner**: 
> - **FACT**: Web Laravel telah memiliki rute dan controller khusus Owner (`Owner\DashboardController`, `SalesReportController`, dll).
> - **GAP**: Terdapat modul Owner di Android (redundansi).
> - **PROPOSED**: Fokuskan pengembangan analisis dan export Excel/PDF hanya pada platform Web agar aplikasi Android lebih ringan.

---

## 7. External Actors

### Payment Gateway
- **EXISTING (FACT)**: **NOT FOUND**. Tidak ada integrasi API Payment Gateway. QRIS di-generate secara *offline hex manipulation* di sisi klien Android.
- **PROPOSED**: Backend Laravel menembak API Payment Gateway saat checkout. Pembayaran sukses mengirimkan Webhook ke Backend.

### WhatsApp Gateway
- **EXISTING (FACT)**: **NOT FOUND**.
- **PROPOSED**: Pengiriman *digital receipt* ke WhatsApp pembeli saat status transaksi berubah menjadi "Lunas".

### Firebase Cloud Messaging (FCM)
- **EXISTING (FACT)**: **NOT FOUND**.
- **PROPOSED**: Ketika Backend menerima Webhook sukses, Backend memanggil API FCM untuk melakukan *push notification* ke tablet Android Kasir agar transaksi otomatis "Selesai".

---

## 8. Before vs After

| Area | Before / FACT | Gap | After / PROPOSED |
| --- | --- | --- | --- |
| **Role** | 4 Role (Kasir, Gudang, Admin, Owner) yang tersebar di Android & Web. | Duplikasi fitur di kedua platform yang membingungkan fokus pengguna. | 3 Role utama. Android murni untuk Kasir & Karyawan operasional; Web murni untuk Owner. |
| **Transaksi** | Kasir memproses transaksi lokal dan manual konfirmasi pembayaran. | Rentan *human error* karena kasir harus mengecek mutasi manual untuk memvalidasi QRIS. | Kasir memproses transaksi, sistem otomatis menunggu konfirmasi validasi pembayaran dari bank. |
| **Stok** | Karyawan mencatat barang masuk/keluar di Android dan tersimpan di SQLite lokal lalu *sync*. | -- | Dipertahankan. Konsep *offline-first* cocok untuk operasional gudang/toko. |
| **Payment** | Client-side string manipulation (QRIS statis diubah nilainya). Konfirmasi manual. | Tidak terintegrasi dengan Payment Gateway nyata; tidak ada callback. | Backend me-request QRIS Dinamis ke Payment Gateway. Status lunas divalidasi via Webhook. |
| **Laporan** | Laporan dapat dilihat di Android dan Web secara bersamaan. | Redundansi kode laporan di Android. | Laporan ekstensif difokuskan pada Web (Owner) untuk kemudahan ekspor dan pembacaan grafik. |

---

## 9. Gap Analysis

| No | Existing / FACT | Gap | Proposed |
| -- | --- | --- | --- |
| 1 | Akses Owner dan Laporan tersedia penuh di aplikasi Android. | Membuat ukuran aplikasi Android membesar dan arsitektur *offline-first* menjadi berat memuat data analitik. | Hapus atau batasi fungsi Owner di Android; fokuskan fitur pelaporan eksekutif eksklusif di Web Portal. |
| 2 | QRIS di-generate menggunakan modifikasi teks hex di sisi aplikasi Android (`PaymentFragment.kt`). | QRIS tidak memiliki perlindungan *transaction ID* di server Payment Gateway, menyulitkan rekonsiliasi dana masuk. | Implementasi API Payment Gateway sejati (Midtrans/Xendit) via Backend. |
| 3 | Konfirmasi pembayaran non-tunai dilakukan manual oleh kasir (Klik tombol "Selesai"). | Kasir bisa tertipu struk palsu atau salah memverifikasi mutasi. | Pembuatan *Endpoint Webhook* di Laravel untuk validasi otomatis. |
| 4 | Komunikasi Backend ke Android hanya berjalan satu arah (*Pull / Sync Worker* dari Android ke Server). | Android tidak tahu jika ada *update* dari server secara langsung tanpa menarik data (membutuhkan aksi manual). | Implementasi Firebase Cloud Messaging (FCM) untuk komunikasi dua arah (*Push* dari server ke klien). |
| 5 | Struk belanja dicetak sepenuhnya secara fisik menggunakan printer thermal Bluetooth. | Menambah beban biaya kertas dan tidak mendukung pelestarian lingkungan (*paperless*). | Integrasi WhatsApp Gateway sebagai alternatif opsional pemberian struk secara digital. |

---

## 10. Proposed Development Direction

Berdasarkan analisis *gap*, pengembangan difokuskan pada:
1. **Refactoring Arsitektur Platform**: Menyederhanakan Android khusus untuk POS dan Gudang, serta memperkaya Web Laravel khusus untuk Owner.
2. **Integrasi Backend to Gateway**: Membangun modul *checkout* di Laravel yang meneruskan permintaan ke Xendit/Midtrans.
3. **Automasi Status Transaksi**: Menyiapkan rute webhook di Laravel dan skrip pemicu FCM ke Android.

---

## 11. Requirement Priority

- **P0 — Core**: Pemeliharaan stabilitas Transaksi POS, Sinkronisasi Lokal-Server, dan Laporan Owner (Fitur Existing).
- **P1 — Important**: Integrasi Payment Gateway API & Webhook.
- **P2 — Enhancement**: Push Notification (FCM) & WhatsApp Digital Receipt.

---

## 12. Ringkasan Akhir (Summary)

**FACT / EXISTING**
- Aplikasi Android offline-first dengan SQLite berjalan dengan baik untuk Kasir dan Karyawan Gudang.
- Web Backend Laravel memiliki rute dashboard dan pelaporan yang sudah berfungsi untuk Owner.
- Cetak struk termal Bluetooth telah tersedia di sisi aplikasi Android.
- Terdapat fungsi sinkronisasi (SyncWorker) untuk mengirim transaksi SQLite ke MySQL.

**PARTIAL**
- Modul QRIS tersedia di Android, namun hanya menggunakan manipulasi *string statis* lokal dan konfirmasi lunas manual tanpa *payment gateway* sesungguhnya.
- Pembagian platform tersedia, namun semua role memiliki modul laporan di kedua *environment* (Web & Android).

**SRS REQUIREMENT**
- Kebutuhan pembayaran digital dan pengelolaan laporan eksekutif telah didokumentasikan di SRS asli Kelompok 3.

**PROPOSED**
- Pemisahan batas sistem secara ketat: Operasional di Android, Pengawasan di Web.
- Integrasi Payment Gateway (Xendit) untuk pembuatan QRIS Dinamis API.
- Pembuatan Webhook Callback di sisi backend.
- Penggunaan FCM dan WhatsApp Gateway.

**ASSUMPTION**
- `ASSUMPTION: Tidak digunakan.` *(Seluruh analisis didasarkan pada penelusuran arsitektur source code pada repositori SIKMP Android dan api-koperasi Laravel).*

**NOT FOUND**
- Tidak ditemukan implementasi API Payment Gateway.
- Tidak ditemukan implementasi Webhook di Laravel.
- Tidak ditemukan integrasi layanan FCM maupun WhatsApp Gateway di source code saat ini.
