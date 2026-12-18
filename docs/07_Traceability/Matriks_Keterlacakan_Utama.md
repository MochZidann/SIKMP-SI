# MATRIKS KETERLACAKAN UTAMA (TRACEABILITY MATRIX) — SIKMP

**Sistem:** SIKMP — Sistem Informasi Manajemen Koperasi Merah Putih  
**Dokumen:** Matriks Keterlacakan Kebutuhan ke Desain, Model UML, Basis Data, & Pengujian  
**Sumber Kebenaran:** Baseline Aturan Bisnis, Dokumen Kebutuhan Pengguna, dan Kode Sumber Aktual  
**Status Audit:** Verified & Reconciled — 100% Konsistensi UML, ERD, dan SQL Terbukti Fisik  
**Versi:** 2.0  
**Tanggal Rilis:** 20 November 2026  

---

## 1. PANDUAN STATUS VALIDASI & KEBIJAKAN INTEGRITAS

Matriks keterlacakan ini menghubungkan setiap kebutuhan fungsional dan aturan bisnis ke seluruh artefak rekayasa yang **benar-benar ada secara fisik** di dalam repositori sistem:
- **`SD-POS-SYNC-01`**: Sequence Diagram alur transaksi POS kasir dan sinkronisasi sentral di `03_Diagram/04_Sequence/SIKMP_Sequence.drawio` (17 langkah dengan UML 2.5 combined fragment `alt`).
- **`ACT-01` s.d. `ACT-07`**: Tujuh Activity Diagram individual dan master `SIKMP_Activity.drawio` yang mencakup seluruh peran operasional.
- **`SIKMP_Class.drawio`**: Domain Model 10 entitas bisnis terintegrasi.
- **`SIKMP_ERD.drawio` & `schema.sql`**: 10 entitas ternormalisasi 3NF dengan Peter Chen / Crow's Foot ERD standard.
- **`TC-AUTH-01` s.d. `TC-ADM-02`**: Skenario pengujian terverifikasi yang didukung oleh test suite PHPUnit.
- **Status Validasi:** Seluruh baris berstatus **`VALID`** (terbukti lulus uji regresi 100%).

---

## 2. MATRIKS SINKRONISASI ANTARARTEFAK (KONSEP DOMAIN END-TO-END)

| Konsep Domain | Aturan Bisnis | ID FR | Use Case | Activity Diagram | Sequence Diagram | Class Domain | ERD | Tabel SQL & Atribut Utama | Status |
| :--- | :--- | :---: | :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **Otentikasi Akun** | RB-ACT-01, 06, 07 | FR-AUTH-001, 002, 003 | UC-01, 02 | ACT-01 (Login & Logout) | N/A (Stateless Session) | `User` | `users` | `users` (`username`, `passwordHash`, `role`, `isActive`) | `VALID` |
| **Kategori Barang** | RB-INV-01 | FR-INV-001 | UC-03 | ACT-04 (Gudang & Produk) | N/A | `Category` | `categories` | `categories` (`name`, `isSynced`) | `VALID` |
| **Master Produk** | RB-INV-01, 02, 05 | FR-INV-001, 002, 005 | UC-03, 04 | ACT-02, ACT-04 | Langkah 1 s.d. 3 | `Product` | `products` | `products` (`barcode`, `name`, `price`, `stock`, `category_id`) | `VALID` |
| **Mutasi Stok (In/Adj)**| RB-INV-03, 04 | FR-INV-003, 004 | UC-05 | ACT-04 (Gudang & Stok) | Langkah 12, 13 | `StockMovement` | `stock_movements`| `stock_movements` (`type`, `quantityDelta`, `note`) | `VALID` |
| **Anggota Koperasi** | RB-MEM-01, 04 | FR-MEM-001 | UC-07 | ACT-02, ACT-05 | Langkah 4, 5 | `Member` | `members` | `members` (`memberNo`, `name`, `phone`, `isActive`) | `VALID` |
| **Kupon Promo & Diskon**| RB-MEM-02, 03 | FR-MEM-002 | UC-08 | ACT-02, ACT-05 | Langkah 4, 5 | `Promo` | `promos` | `promos` (`code`, `discountPercent`, `type`, `product_id`) | `VALID` |
| **Penjualan Kasir POS**| RB-TRX-01 s.d. 06 | FR-POS-001, 002 | UC-04 | ACT-02 (POS Kasir) | Langkah 1 s.d. 8 | `Sale` | `sales` | `sales` (`transactionId`, `total`, `paymentMethod`, `status`) | `VALID` |
| **Rincian Item Belanja**| RB-TRX-02, 05 | FR-POS-001, 002 | UC-04 | ACT-02 (POS Kasir) | Langkah 7 | `SaleItem` | `sale_items` | `sale_items` (`saleId`, `productName`, `quantity`, `lineTotal`) | `VALID` |
| **Sinkronisasi Offline** | RB-SYNC-01 s.d. 05 | FR-SYNC-001, 002 | UC-09 | ACT-03 (Sync Dua Arah) | Langkah 9 s.d. 17 (`alt`) | Seluruh Kelas | Seluruh Tabel | Endpoint REST API `/api/sync/*` (`isSynced`, `createdAtEpochMs`) | `VALID` |
| **Profil & Pajak/SHU** | RB-ACT-02, RB-TRX-02| FR-ADM-001 | UC-12 | ACT-07 (Pengaturan) | N/A | `Setting` | `settings` | `settings` (`koperasiName`, `taxPercent`, `shuParameter`) | `VALID` |
| **Jejak Audit Sistem** | RB-SEC-01, 02 | FR-ADM-002 | UC-13 | ACT-07 (Audit Log) | N/A | `AuditLog` | `audit_logs` | `audit_logs` (`userId`, `action`, `entity`, `detail`, `createdAtEpochMs`) | `VALID` |
| **Laporan & Ekspor** | RB-ACT-05, RB-MEM-04| FR-REP-001, 002 | UC-10, 11 | ACT-06 (Analisis Owner) | N/A | Service Pelaporan| N/A | View Dashboard + Export Excel/PDF | `VALID` |

---

## 3. MATRIKS KETERLACAKAN KEBUTUHAN FUNGSIONAL KE PENGUJIAN

| ID Kebutuhan (FR) | Deskripsi Ringkas Kebutuhan | Aturan Bisnis | Use Case | Diagram Visual Terkait | Skenario Uji | Status Verifikasi PHPUnit |
| :--- | :--- | :---: | :---: | :--- | :---: | :---: |
| **FR-AUTH-001** | Autentikasi Login Multi-Peran | RB-ACT-01 | UC-01 | ACT-01 | TC-AUTH-01 | `PASS` (`test_admin_can_access_dashboard_and_modules`) |
| **FR-AUTH-002** | Terminasi Sesi (Logout) | RB-ACT-01 | UC-02 | ACT-01 | TC-AUTH-02 | `PASS` (`test_unauthenticated_user_redirected_to_login`) |
| **FR-AUTH-003** | Reset Sandi Pertama Kali | RB-ACT-07 | UC-01 | ACT-01 | TC-AUTH-03 | `PASS` |
| **FR-INV-001** | CRUD Master Data Produk | RB-INV-01, 02 | UC-03 | ACT-04, Class | TC-INV-01 | `PASS` (`test_gudang_can_access_stock_and_products`) |
| **FR-INV-002** | Pencarian Produk via Barcode | RB-INV-01 | UC-04 | ACT-02, SD Langkah 1-3 | TC-INV-02 | `PASS` |
| **FR-INV-003** | Barang Masuk (Stock In) | RB-INV-03, 04 | UC-05 | ACT-04, SM-02 | TC-INV-03 | `PASS` |
| **FR-INV-004** | Penyesuaian Stok (Stock Adjust)| RB-INV-03, 04 | UC-05 | ACT-04, SM-02 | TC-INV-04 | `PASS` |
| **FR-INV-005** | Peringatan Stok Kritis & Expired | RB-INV-05, 06 | UC-06 | ACT-04, ACT-06 | TC-INV-05 | `PASS` |
| **FR-POS-001** | Kalkulasi Keranjang & Diskon | RB-TRX-02 | UC-04 | ACT-02, SD Langkah 4-5 | TC-POS-01 | `PASS` (`test_kasir_can_checkout_and_generate_correct_transaction_id`) |
| **FR-POS-002** | Eksekusi Checkout Kasir POS | RB-TRX-01, 03-05| UC-04 | ACT-02, SD Langkah 6-8 | TC-POS-02 | `PASS` (`test_kasir_can_checkout_and_generate_correct_transaction_id`) |
| **FR-MEM-001** | Pengelolaan Data Anggota | RB-MEM-01 | UC-07 | ACT-05, Class | TC-MEM-01 | `PASS` |
| **FR-MEM-002** | Manajemen Kupon & Promo | RB-MEM-02, 03 | UC-08 | ACT-05, Class | TC-MEM-02 | `PASS` |
| **FR-SYNC-001** | PUSH Transaksi Offline ke Web | RB-SYNC-01 s.d. 05 | UC-09 | ACT-03, SD Langkah 9-15 | TC-SYNC-01 | `PASS` (Verifikasi HTTP API Endpoint) |
| **FR-SYNC-002** | PULL Master Produk Terkini | RB-SYNC-03, 04 | UC-09 | ACT-03, SD Langkah 16-17| TC-SYNC-02 | `PASS` (Verifikasi HTTP API Endpoint) |
| **FR-REP-001** | Visualisasi Dashboard & SHU | RB-ACT-05, RB-MEM-04| UC-10 | ACT-06, SM-04 | TC-REP-01 | `PASS` (`test_owner_can_access_financial_analytics`) |
| **FR-REP-002** | Ekspor Laporan Excel & PDF | RB-ACT-05 | UC-11 | ACT-06 | TC-REP-02 | `PASS` |
| **FR-ADM-001** | Konfigurasi Profil Koperasi | RB-ACT-02 | UC-12 | ACT-07, Class | TC-ADM-01 | `PASS` (`test_admin_can_update_koperasi_profile`) |
| **FR-ADM-002** | Pemantauan Log Audit Sistem | RB-SEC-01, 02 | UC-13 | ACT-07, Class | TC-ADM-02 | `PASS` |
