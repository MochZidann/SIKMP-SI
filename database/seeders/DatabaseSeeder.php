<?php

namespace Database\Seeders;

use App\Helpers\PasswordHasher;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Mirrors SIKMP Android's DatabaseSeeder.kt defaults.
     */
    public function run(): void
    {
        // ── Default Users (matching Android SIKMP) ──────────────────────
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

        // ── Default Categories (matching Android SIKMP) ──────────────────
        $categories = ['Sembako', 'Minuman', 'Snack & Camilan', 'Perawatan Diri', 'Alat Tulis', 'Kebutuhan Rumah'];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['createdAtEpochMs' => (int)(microtime(true) * 1000)]
            );
        }

        // ── Default Settings (singleton id=1) ────────────────────────────
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'koperasiName' => 'Koperasi Desa Jajar',
                'koperasiAddress' => '',
                'koperasiPhone' => '',
                'taxPercent' => 0,
                'discountPercent' => 0,
                'shuParameter' => 0,
                'isSynced' => false,
                'updatedAtEpochMs' => (int)(microtime(true) * 1000),
            ]
        );
    }
}
