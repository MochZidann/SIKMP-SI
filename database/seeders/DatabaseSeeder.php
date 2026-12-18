<?php

namespace Database\Seeders;

use App\Helpers\PasswordHasher;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Member;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Mirrors SIKMP Android & Web catalog with 36 real products and images.
     */
    public function run(): void
    {
        // ── Default Users (matching SIKMP credentials) ──────────────────
        $defaultUsers = [
            ['name' => 'Admin Sistem', 'username' => 'admin', 'role' => 'ADMIN_SISTEM'],
            ['name' => 'Kasir',        'username' => 'kasir', 'role' => 'KASIR'],
            ['name' => 'Admin Gudang', 'username' => 'gudang', 'role' => 'ADMIN_GUDANG'],
            ['name' => 'Owner',        'username' => 'owner', 'role' => 'OWNER_PENGAWAS'],
        ];

        foreach ($defaultUsers as $userData) {
            if (!User::where('username', $userData['username'])->exists()) {
                $salt = PasswordHasher::generateSalt();
                $hash = PasswordHasher::hash('123456', $salt);

                User::create([
                    'name' => $userData['name'],
                    'username' => $userData['username'],
                    'passwordHash' => $hash,
                    'salt' => $salt,
                    'role' => $userData['role'],
                    'isActive' => true,
                    'needsPasswordReset' => false,
                    'createdAtEpochMs' => (int)(microtime(true) * 1000),
                ]);
            }
        }

        // ── Default Categories (matching Android & Web SIKMP) ───────────
        $categories = [
            1 => 'Sembako',
            2 => 'Minuman',
            3 => 'Snack & Camilan',
            4 => 'Perawatan Diri',
            5 => 'Alat Tulis',
            6 => 'Kebutuhan Rumah',
        ];

        foreach ($categories as $id => $name) {
            Category::firstOrCreate(
                ['id' => $id],
                ['name' => $name, 'createdAtEpochMs' => (int)(microtime(true) * 1000)]
            );
        }

        // ── Default Settings (singleton id=1) ────────────────────────────
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'koperasiName' => 'Koperasi Merah Putih Desa Jajar',
                'koperasiAddress' => 'Jalan Raya Desa Jajar No. 01',
                'koperasiPhone' => '081234567890',
                'taxPercent' => 0,
                'discountPercent' => 0,
                'shuParameter' => 10,
                'isSynced' => false,
                'updatedAtEpochMs' => (int)(microtime(true) * 1000),
            ]
        );

        // ── Default Products (36 Katalog Lengkap dengan Gambar) ──────────
        $products = [
            [
                'barcode' => '8999999001',
                'name' => 'Beras Rojolele 5kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 68000,
                'purchasePrice' => 62000,
                'stock' => 50,
                'minimumStock' => 10,
                'imagePath' => 'products/QbWAWrPmkp302aKhccerlHDJUAjsNC7fL5ySGc3s.jpg',
            ],
            [
                'barcode' => '8999999002',
                'name' => 'Minyak Goreng Bimoli 2L',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 38000,
                'purchasePrice' => 34000,
                'stock' => 40,
                'minimumStock' => 10,
                'imagePath' => 'products/pijjlqq3e6brtwGfXBH7Hydy1T8pMSMXTrIctjEg.jpg',
            ],
            [
                'barcode' => '8999999003',
                'name' => 'Gula Pasir Gulaku 1kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 18000,
                'purchasePrice' => 16000,
                'stock' => 60,
                'minimumStock' => 15,
                'imagePath' => 'products/OeoH8H5JLxv4f9gFBVkQHj88VjBVrD0RFD9QmiOA.jpg',
            ],
            [
                'barcode' => '8999999006',
                'name' => 'Indomie Goreng Spesial 85g',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 3500,
                'purchasePrice' => 2900,
                'stock' => 120,
                'minimumStock' => 20,
                'imagePath' => 'products/4Zpd0Ng7KeieGrotS6oMy42OpdpR7LNqvCTy9vMN.jpg',
            ],
            [
                'barcode' => '8999999100015',
                'name' => 'Beras Premium 5kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 65000,
                'purchasePrice' => 58000,
                'stock' => 16,
                'minimumStock' => 10,
                'imagePath' => 'products/QbWAWrPmkp302aKhccerlHDJUAjsNC7fL5ySGc3s.jpg',
            ],
            [
                'barcode' => '8999999100022',
                'name' => 'Minyak Goreng 1L',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 17000,
                'purchasePrice' => 14500,
                'stock' => 80,
                'minimumStock' => 20,
                'imagePath' => 'products/pijjlqq3e6brtwGfXBH7Hydy1T8pMSMXTrIctjEg.jpg',
            ],
            [
                'barcode' => '8999999100039',
                'name' => 'Gula Pasir 1kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 15000,
                'purchasePrice' => 12500,
                'stock' => 33,
                'minimumStock' => 15,
                'imagePath' => 'products/OeoH8H5JLxv4f9gFBVkQHj88VjBVrD0RFD9QmiOA.jpg',
            ],
            [
                'barcode' => '8999999100046',
                'name' => 'Tepung Terigu 1kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 13000,
                'purchasePrice' => 10500,
                'stock' => 40,
                'minimumStock' => 10,
                'imagePath' => 'products/gDiINcTzlOdayt2Wnz80ic0VZn0FkC1vejpnuC1U.jpg',
            ],
            [
                'barcode' => '8999999100053',
                'name' => 'Garam Halus 500g',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 4000,
                'purchasePrice' => 2500,
                'stock' => 100,
                'minimumStock' => 20,
                'imagePath' => 'products/vwL3ZxRPTtfPa9zYEYd1DmfE596wC9fZmlUjqVH2.webp',
            ],
            [
                'barcode' => '8999999100060',
                'name' => 'Mie Instan Goreng',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 3500,
                'purchasePrice' => 2800,
                'stock' => 200,
                'minimumStock' => 50,
                'imagePath' => 'products/4Zpd0Ng7KeieGrotS6oMy42OpdpR7LNqvCTy9vMN.jpg',
            ],
            [
                'barcode' => '8999999100077',
                'name' => 'Telur Ayam 1kg',
                'category' => 'Sembako',
                'category_id' => 1,
                'price' => 27000,
                'purchasePrice' => 23000,
                'stock' => 30,
                'minimumStock' => 10,
                'imagePath' => 'products/GlCigukkFhPXdo5Bffvc8gT3A9rdtMvwCkIStvH4.jpg',
            ],
            [
                'barcode' => '8999999004',
                'name' => 'Kopi Kapal Api Spesial 165g',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 15000,
                'purchasePrice' => 12500,
                'stock' => 35,
                'minimumStock' => 5,
                'imagePath' => 'products/IP6VtXMCJjKmQ8myrGwwY5gYvPdzo2BesApeKeMB.jpg',
            ],
            [
                'barcode' => '8999999005',
                'name' => 'Teh Celup Sosro 30s',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 8000,
                'purchasePrice' => 6500,
                'stock' => 45,
                'minimumStock' => 10,
                'imagePath' => 'products/lpU69bPq9CQFzkHQ5VfFzqcpHE7W5KBjZnniEz3B.jpg',
            ],
            [
                'barcode' => '8992388100018',
                'name' => 'Air Mineral 600ml',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 4000,
                'purchasePrice' => 2800,
                'stock' => 140,
                'minimumStock' => 30,
                'imagePath' => 'products/GCTT6OChbHfaA89mXbyPkPyyy7cR6Q6Qt1cnE6ri.jpg',
            ],
            [
                'barcode' => '8992388100025',
                'name' => 'Air Mineral 1500ml',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 7000,
                'purchasePrice' => 5000,
                'stock' => 314,
                'minimumStock' => 20,
                'imagePath' => 'products/cRVI1K66nJostj2mUteXl1BDec5AvzsxSIn9GOAS.jpg',
            ],
            [
                'barcode' => '8992388100032',
                'name' => 'Teh Botol 350ml',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 6000,
                'purchasePrice' => 4500,
                'stock' => 60,
                'minimumStock' => 15,
                'imagePath' => 'products/lpU69bPq9CQFzkHQ5VfFzqcpHE7W5KBjZnniEz3B.jpg',
            ],
            [
                'barcode' => '8992388100049',
                'name' => 'Kopi Sachet 3in1',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 3000,
                'purchasePrice' => 2200,
                'stock' => 120,
                'minimumStock' => 30,
                'imagePath' => 'products/IP6VtXMCJjKmQ8myrGwwY5gYvPdzo2BesApeKeMB.jpg',
            ],
            [
                'barcode' => '8992388100056',
                'name' => 'Susu UHT Full Cream 200ml',
                'category' => 'Minuman',
                'category_id' => 2,
                'price' => 5500,
                'purchasePrice' => 4200,
                'stock' => 64,
                'minimumStock' => 24,
                'imagePath' => 'products/uga7wk8m9vl3uNYvXstgLvUrWcUxZGimX6a6YRoC.png',
            ],
            [
                'barcode' => '8991234100011',
                'name' => 'Keripik Kentang 68g',
                'category' => 'Snack & Camilan',
                'category_id' => 3,
                'price' => 12000,
                'purchasePrice' => 9500,
                'stock' => 16,
                'minimumStock' => 10,
                'imagePath' => 'products/oWwgd0wrs0dSwdveYnILkLT2vCsK2ygoUqvpgZts.webp',
            ],
            [
                'barcode' => '8991234100028',
                'name' => 'Biskuit Coklat 130g',
                'category' => 'Snack & Camilan',
                'category_id' => 3,
                'price' => 10000,
                'purchasePrice' => 7500,
                'stock' => 32,
                'minimumStock' => 10,
                'imagePath' => 'products/K4flG3oleIUJhE6NFJ2a3TZZ3ot4hQ9FXy0iTZa2.png',
            ],
            [
                'barcode' => '8991234100035',
                'name' => 'Wafer Renyah 145g',
                'category' => 'Snack & Camilan',
                'category_id' => 3,
                'price' => 9000,
                'purchasePrice' => 6800,
                'stock' => 45,
                'minimumStock' => 10,
                'imagePath' => 'products/pSxjaySJkBHzTUXZfQdD55BWQKJFTW4igLjunKNZ.jpg',
            ],
            [
                'barcode' => '8991234100042',
                'name' => 'Permen Karet Roll',
                'category' => 'Snack & Camilan',
                'category_id' => 3,
                'price' => 2000,
                'purchasePrice' => 1200,
                'stock' => 100,
                'minimumStock' => 20,
                'imagePath' => 'products/vQkvffbVLWYNi6cVuHKihpEIE7A6UsuYZciIxRZZ.jpg',
            ],
            [
                'barcode' => '8993456100013',
                'name' => 'Sabun Mandi 85g',
                'category' => 'Perawatan Diri',
                'category_id' => 4,
                'price' => 4500,
                'purchasePrice' => 3200,
                'stock' => 60,
                'minimumStock' => 15,
                'imagePath' => 'products/n0nwhNYniiGRP73YUQRjcfl9y2LNGlzmcYz6S7yP.jpg',
            ],
            [
                'barcode' => '8993456100020',
                'name' => 'Shampo Sachet 10ml',
                'category' => 'Perawatan Diri',
                'category_id' => 4,
                'price' => 1500,
                'purchasePrice' => 900,
                'stock' => 200,
                'minimumStock' => 50,
                'imagePath' => 'products/zvYH1uMviybGMIeR6ryowEEofl1elNjcrQrpqB70.jpg',
            ],
            [
                'barcode' => '8993456100037',
                'name' => 'Pasta Gigi 75g',
                'category' => 'Perawatan Diri',
                'category_id' => 4,
                'price' => 8000,
                'purchasePrice' => 5800,
                'stock' => 50,
                'minimumStock' => 10,
                'imagePath' => 'products/kKk8XeHy97EEZD38QKYIbPlmpTIKewl6x5lI1mf5.webp',
            ],
            [
                'barcode' => '8993456100044',
                'name' => 'Sikat Gigi Dewasa',
                'category' => 'Perawatan Diri',
                'category_id' => 4,
                'price' => 7000,
                'purchasePrice' => 4500,
                'stock' => 30,
                'minimumStock' => 5,
                'imagePath' => 'products/ycmAe5WHQl6Oes3GY38bKFsiYh18p0uw0nSub2CK.jpg',
            ],
            [
                'barcode' => '8993456100051',
                'name' => 'Detergen Bubuk 1kg',
                'category' => 'Perawatan Diri',
                'category_id' => 4,
                'price' => 18000,
                'purchasePrice' => 14000,
                'stock' => 21,
                'minimumStock' => 10,
                'imagePath' => 'products/rAighvQf1yC5UpTlElRxKwp3QfxHigIoCnruuAtW.jpg',
            ],
            [
                'barcode' => '8994567100010',
                'name' => 'Pulpen Biru',
                'category' => 'Alat Tulis',
                'category_id' => 5,
                'price' => 3000,
                'purchasePrice' => 1800,
                'stock' => 100,
                'minimumStock' => 20,
                'imagePath' => 'products/jBW3SONQxBOnhB6cyYDxtuzMv6Y7AYeM1citBtFj.webp',
            ],
            [
                'barcode' => '8994567100027',
                'name' => 'Buku Tulis 58 Lembar',
                'category' => 'Alat Tulis',
                'category_id' => 5,
                'price' => 5000,
                'purchasePrice' => 3500,
                'stock' => 74,
                'minimumStock' => 20,
                'imagePath' => 'products/QYK7IAIq0tKxCx0ZsgovNBby2AbVc0iZwd7cNnbF.jpg',
            ],
            [
                'barcode' => '8994567100034',
                'name' => 'Pensil 2B',
                'category' => 'Alat Tulis',
                'category_id' => 5,
                'price' => 2500,
                'purchasePrice' => 1500,
                'stock' => 120,
                'minimumStock' => 30,
                'imagePath' => 'products/n93vHIQoyAagamLKxSemEjCWHbnCKwDVQttkI4ay.webp',
            ],
            [
                'barcode' => '8994567100041',
                'name' => 'Penghapus Putih',
                'category' => 'Alat Tulis',
                'category_id' => 5,
                'price' => 2000,
                'purchasePrice' => 1000,
                'stock' => 100,
                'minimumStock' => 20,
                'imagePath' => 'products/0xFbLNYkyr9zTuTaQAB6lJa8hbLU3e0hf3JYnCke.jpg',
            ],
            [
                'barcode' => '501117896574',
                'name' => 'Buku Tulis Vision B5',
                'category' => 'Alat Tulis',
                'category_id' => 5,
                'price' => 6000,
                'purchasePrice' => 5000,
                'stock' => 10,
                'minimumStock' => 5,
                'imagePath' => 'https://ltuxfidbgkvbxmxmmcqb.supabase.co/storage/v1/object/public/product-images/products/prod_buku_tulis_vision_b5_1791856056104.jpg',
            ],
            [
                'barcode' => '8995678100012',
                'name' => 'Kantong Plastik 1/2kg',
                'category' => 'Kebutuhan Rumah',
                'category_id' => 6,
                'price' => 8000,
                'purchasePrice' => 5500,
                'stock' => 50,
                'minimumStock' => 10,
                'imagePath' => 'products/Mqczo5b6HWZb7TtNEmkOOyjteDj9lUkdcarAj95U.webp',
            ],
            [
                'barcode' => '8995678100029',
                'name' => 'Korek Api Gas',
                'category' => 'Kebutuhan Rumah',
                'category_id' => 6,
                'price' => 5000,
                'purchasePrice' => 3200,
                'stock' => 40,
                'minimumStock' => 10,
                'imagePath' => 'products/jrMZzbZVi3XtrmA9VDUwOU9gyE6QLMwRodfm6gvI.webp',
            ],
            [
                'barcode' => '8995678100036',
                'name' => 'Lilin Batang 6 pcs',
                'category' => 'Kebutuhan Rumah',
                'category_id' => 6,
                'price' => 6000,
                'purchasePrice' => 4000,
                'stock' => 30,
                'minimumStock' => 5,
                'imagePath' => 'products/TwC5tJFKUS2lXkJTATMTtXQS1QDDYZlAXahWFeRC.png',
            ],
            [
                'barcode' => '8995678100043',
                'name' => 'Tisu Wajah 50 lembar',
                'category' => 'Kebutuhan Rumah',
                'category_id' => 6,
                'price' => 5000,
                'purchasePrice' => 3500,
                'stock' => 60,
                'minimumStock' => 15,
                'imagePath' => 'products/7vZANdRooqnxTpSILKxBQOvb9KySTjIoWz8ifECo.jpg',
            ],
        ];

        $nowEpochMs = (int)(microtime(true) * 1000);
        foreach ($products as $p) {
            $p['createdAtEpochMs'] = $nowEpochMs;
            Product::updateOrCreate(['barcode' => $p['barcode']], $p);
        }

        // ── Default Members ──────────────────────────────────────────────
        $members = [
            ['memberNo' => 'MBR-001', 'name' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Dusun Krajan, RT 01/RW 01, Desa Jajar'],
            ['memberNo' => 'MBR-002', 'name' => 'Siti Aminah', 'phone' => '081298765432', 'address' => 'Dusun Sukosari, RT 03/RW 02, Desa Jajar'],
            ['memberNo' => 'MBR-003', 'name' => 'Joko Widodo', 'phone' => '081345678901', 'address' => 'Dusun Krajan RT 02/RW 01, Desa Jajar'],
            ['memberNo' => 'MBR-004', 'name' => 'Dewi Lestari', 'phone' => '081456789012', 'address' => 'Dusun Sukosari RT 01/RW 02, Desa Jajar'],
            ['memberNo' => 'MBR-005', 'name' => 'Ahmad Fauzi', 'phone' => '081567890123', 'address' => 'Dusun Krajan RT 04/RW 01, Desa Jajar'],
        ];

        foreach ($members as $m) {
            $m['isActive'] = true;
            $m['createdAtEpochMs'] = $nowEpochMs;
            Member::firstOrCreate(['memberNo' => $m['memberNo']], $m);
        }

        // ── Default Promos ───────────────────────────────────────────────
        Promo::firstOrCreate(
            ['code' => 'PROMOHEMAT'],
            [
                'name' => 'Promo Hemat Sembako',
                'description' => 'Diskon 10% minimal belanja Rp 50.000',
                'discountPercent' => 10,
                'validUntilEpochMs' => (int)((microtime(true) + 86400 * 365) * 1000),
                'type' => 'transaksi',
                'min_purchase' => 50000,
                'isActive' => true,
            ]
        );

        Promo::firstOrCreate(
            ['code' => 'DISKONMEMBER'],
            [
                'name' => 'Diskon Anggota Koperasi',
                'description' => 'Diskon spesial 5% untuk semua anggota koperasi',
                'discountPercent' => 5,
                'validUntilEpochMs' => (int)((microtime(true) + 86400 * 365) * 1000),
                'type' => 'transaksi',
                'min_purchase' => 0,
                'isActive' => true,
            ]
        );
    }
}
