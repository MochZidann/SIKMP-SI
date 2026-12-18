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

    public function test_admin_can_view_users_list_and_filter_by_reset_requests(): void
    {
        $this->loginAsRole('ADMIN_SISTEM');

        // Create a user who needs password reset
        User::create([
            'name' => 'Need Reset User',
            'username' => 'need_reset',
            'passwordHash' => 'some_hash',
            'salt' => 'some_salt',
            'role' => 'KASIR',
            'isActive' => true,
            'needsPasswordReset' => true,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        $response = $this->get('/admin/users?tab=reset_requests');
        $response->assertStatus(200);
        $response->assertSee('Need Reset User');
        $response->assertSee('Butuh Reset Password');
    }

    public function test_admin_can_reset_user_password(): void
    {
        $this->loginAsRole('ADMIN_SISTEM');

        $targetUser = User::create([
            'name' => 'Reset Target',
            'username' => 'reset_target',
            'passwordHash' => 'some_hash',
            'salt' => 'some_salt',
            'role' => 'KASIR',
            'isActive' => true,
            'needsPasswordReset' => true,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        $response = $this->from('/admin/users?tab=reset_requests')
            ->post("/admin/users/{$targetUser->id}/reset-password");
        $response->assertRedirect('/admin/users?tab=reset_requests');

        $targetUser->refresh();
        $this->assertFalse((bool)$targetUser->needsPasswordReset);
    }

    public function test_admin_can_update_profile_settings_and_handles_null_phone(): void
    {
        $this->loginAsRole('ADMIN_SISTEM');

        $response = $this->put('/admin/profile', [
            'koperasiName' => 'Koperasi Baru',
            'koperasiAddress' => 'Jalan Baru No. 12',
            'koperasiPhone' => null, // Test fallback to empty string
            'taxPercent' => 10,
            'discountPercent' => 5,
            'shuParameter' => 15000,
            'latitude' => -7.2692,
            'longitude' => 110.4243,
        ]);

        $response->assertRedirect('/admin/profile');

        $setting = Setting::first();
        $this->assertEquals('Koperasi Baru', $setting->koperasiName);
        $this->assertEquals('Jalan Baru No. 12', $setting->koperasiAddress);
        $this->assertEquals('', $setting->koperasiPhone); // Should be saved as empty string
        $this->assertFalse((bool)$setting->isSynced); // Should be set to false
    }

    public function test_kasir_can_checkout_and_generate_correct_transaction_id(): void
    {
        $user = $this->loginAsRole('KASIR');

        $product = \App\Models\Product::create([
            'barcode' => '88888888',
            'name' => 'Kopi Kapal Api',
            'category' => 'Minuman',
            'price' => 5000,
            'purchasePrice' => 4000,
            'stock' => 100,
            'minimumStock' => 5,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        $response = $this->postJson('/kasir/pos/checkout', [
            'items' => [
                [
                    'productId' => $product->id,
                    'qty' => 2,
                ]
            ],
            'paymentMethod' => 'TUNAI',
            'amountPaid' => 10000,
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);

        $todayStr = \Carbon\Carbon::now('Asia/Jakarta')->format('Ymd');
        $expectedTxId = 'TRX-' . $todayStr . '-W0001';

        $response->assertJsonPath('data.transactionId', $expectedTxId);

        $product->refresh();
        $this->assertEquals(98, $product->stock);
    }
}
