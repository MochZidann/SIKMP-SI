# ⚙️ SIKMP API Backend (api-koperasi)

api-koperasi adalah backend API dan web portal sentral untuk **SIKMP (Sistem Informasi Koperasi Merah Putih)**. Proyek ini dibangun menggunakan **Laravel 11** dan dikonfigurasikan agar dapat dideploy secara cepat ke platform cloud seperti **Railway** menggunakan Docker (PHP-FPM + Nginx).

Backend ini bertindak sebagai server sinkronisasi bagi aplikasi **Android SIKMP** (Offline-First client) sekaligus menyediakan antarmuka web bagi **Admin Gudang**, **Kasir POS**, dan **Owner/Pengawas**.

---

## 👥 Anggota Kelompok 7

| No | Nama | GitHub | Role |
| :--- | :--- | :--- | :--- |
| 1 | **Moch. Zidan Akbar Maulana** | [@MochZidann](https://github.com/MochZidann) | Android Lead & Core Developer |
| 2 | **Fahmi Fikan Jati** | [@fahmoioioi](https://github.com/fahmoioioi) | Android Developer & API Integration |
| 3 | **Anisya** | [@anisyap460-arch](https://github.com/anisyap460-arch) | UI/UX Designer & Android UI Developer |
| 4 | **Sindi** | [@sindi408](https://github.com/sindi408) | System Analyst & Documentation Expert |

---

## 🎯 Fitur Backend & API
- **REST API Endpoints**: Menyediakan endpoint untuk otentikasi login pengguna (Admin/Kasir/Owner), pencarian produk cepat berbasis barcode (`/api/products/barcode/{barcode}`), pencatatan transaksi penjualan, sinkronisasi audit logs, dan sinkronisasi data mutasi stok.
- **Kasir Point of Sale (POS) Web**: Menyediakan portal kasir berbasis web yang responsif dengan fitur pencarian barang, scanner kamera barcode terintegrasi (`html5-qrcode`), audio beeping, dan printer support.
- **QRIS Dinamis (Client-Side)**: Kalkulasi pembayaran instan dengan QRIS dinamis berbasis total belanja kasir, menghitung ulang CRC16/CCITT secara otomatis untuk menampilkan QR code bayar yang tepat.
- **Manajemen Inventori & Mutasi**: Kelola data master barang (tambah, edit, hapus, upload gambar produk, cetak barcode) serta pelacakan kartu stok dan riwayat penyesuaian (*stock in/out*).
- **Laporan Statistik (Owner Portal)**: Visualisasi grafik omzet penjualan harian, tren mutasi barang, ekspor rekapan data kasir ke file Excel (.xlsx).

---

## 🛠️ Docker & Railway Stack
Agar dapat berjalan dengan andal di Railway, proyek ini dikemas menggunakan arsitektur **Docker Multi-Stage Build**:
- **Stage 1 (Frontend Builder)**: Menggunakan Node.js 20-alpine untuk mengompilasi assets JavaScript, Tailwind CSS, dan AlpineJS via Vite (`npm run build`).
- **Stage 2 (Runtime Server)**: Menggunakan PHP 8.3-FPM + Nginx secara berdampingan dalam satu container (menghindari konflik multi-processing module Apache).
- **Startup Engine (`start.sh`)**: Skrip inisialisasi runtime otomatis yang menangani pembuatan APP_KEY, migrasi database (`php artisan migrate`), pembuatan symlink storage, caching route/konfigurasi, pembersihan otomatis konfigurasi Nginx bawaan untuk menghindari konflik *duplicate server*, dan pemantauan socket PHP-FPM sebelum mengaktifkan Nginx.

---

## 🚀 Panduan Deploy ke Railway

### 1️⃣ Persiapan Repositori
Pastikan Anda sudah menginisialisasi Git di repositori backend ini dan mengunggahnya ke GitHub:
```bash
git init
git add .
git commit -m "Initial backend setup for Railway"
# Hubungkan ke GitHub repository milik Anda
git remote add origin https://github.com/UsernameAnda/api-koperasi.git
git branch -M main
git push -u origin main
```

### 2️⃣ Hubungkan ke Railway
1. Masuk ke dashboard [Railway.app](https://railway.app/).
2. Buat proyek baru (**New Project**), lalu pilih **Deploy from GitHub repo** dan hubungkan ke repositori `api-koperasi` Anda.
3. Railway akan mendeteksi `Dockerfile` di root direktori dan otomatis menggunakannya sebagai resep build container.

### 3️⃣ Tambahkan Database Layanan (MySQL)
1. Di proyek Railway Anda, klik **+ Add** -> **Database** -> **MySQL**.
2. Railway akan otomatis membuatkan instansi database MySQL dan memberikan kredensial koneksi.

### 4️⃣ Konfigurasi Environment Variables
Masuk ke tab **Variables** di Railway Service Anda, dan salin variabel di bawah ini (ubah nilainya sesuai dengan kredensial MySQL Railway Anda):

```env
APP_ENV=production
APP_DEBUG=false
FILESYSTEM_DISK=public
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr
LOG_LEVEL=error

# Sesuaikan dengan Database MySQL dari Railway
DB_CONNECTION=mysql
DB_HOST=mysql.railway.internal        # Contoh host internal Railway
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=password_dari_railway

# URL Publik Railway Anda (otomatis di-generate setelah deploy selesai)
APP_URL=https://nama-aplikasi-anda.up.railway.app
```

---

## 📱 Hubungkan dengan Client Android (SIKMP)
Setelah backend berhasil aktif dan berjalan di Railway:
1. Salin domain HTTPS publik Railway Anda (contoh: `https://api-koperasi-production.up.railway.app`).
2. Tempelkan URL tersebut ke konfigurasi endpoint API di aplikasi Android SIKMP Anda pada file `com/kopdes/kopdesjajar/data/network/` agar aplikasi offline-first Android dapat melakukan sinkronisasi data secara online dengan backend Anda di cloud.

---

## 📜 Lisensi
Proyek ini dilisensikan di bawah **MIT License**. Lihat berkas [LICENSE](LICENSE) untuk informasi selengkapnya.
