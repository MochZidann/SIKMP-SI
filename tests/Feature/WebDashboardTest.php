<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed default setting
        Setting::create([
            'koperasiName' => 'Koperasi Unit Jajar',
            'koperasiAddress' => 'Jalan Jajar Raya',
            'koperasiPhone' => '0271-123456',
            'taxPercent' => 11,
            'discountPercent' => 5,
            'shuParameter' => 10,
            'isSynced' => false,
            'updatedAtEpochMs' => (int)(microtime(true) * 1000),
        ]);
    }

    /**
     * Helper to create a user and initiate session
     */
    protected function loginAsRole(string $role): User
    {
        $user = User::create([
            'name' => 'Test ' . $role,
            'username' => 'test_' . strtolower($role),
            'passwordHash' => 'dummy_hash',
            'salt' => 'dummy_salt',
            'role' => $role,
            'isActive' => true,
            'needsPasswordReset' => false,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        $this->withSession([
            'auth_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
            ]
        ]);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_dashboard_but_not_others(): void
    {
        $this->loginAsRole('ADMIN_SISTEM');

        // Can access admin dashboard
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);

        // Cannot access gudang dashboard
        $response = $this->get('/gudang/dashboard');
        $response->assertStatus(403);
    }

    public function test_gudang_can_access_gudang_dashboard_but_not_others(): void
    {
        $this->loginAsRole('ADMIN_GUDANG');

        // Can access gudang dashboard
        $response = $this->get('/gudang/dashboard');
        $response->assertStatus(200);

        // Cannot access admin dashboard
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_kasir_can_access_kasir_dashboard_but_not_others(): void
    {
        $this->loginAsRole('KASIR');

        // Can access kasir dashboard
        $response = $this->get('/kasir/dashboard');
        $response->assertStatus(200);

        // Can access POS screen
        $response = $this->get('/kasir/pos');
        $response->assertStatus(200);

        // Cannot access admin dashboard
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_owner_can_access_owner_dashboard_but_not_others(): void
    {
        $this->loginAsRole('OWNER_PENGAWAS');

        // Can access owner dashboard
        $response = $this->get('/owner/dashboard');
        $response->assertStatus(200);

        // Cannot access admin dashboard
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }
}
