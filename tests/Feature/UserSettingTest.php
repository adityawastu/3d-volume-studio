<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_user_settings(): void
    {
        $response = $this->get('/settings/users');

        $response->assertRedirect('/login');
    }

    public function test_super_admin_can_view_user_and_team_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@volumestudio.com',
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($user)->get('/settings/users');

        $response->assertStatus(200);
        $response->assertSee('Pengguna &amp; Tim', false);
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi@volumestudio.com');
        $response->assertSee('Super Admin');
    }

    public function test_super_admin_can_create_new_team_member(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)->post('/settings/users', [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@volumestudio.com',
            'role' => 'admin',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/settings/users');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@volumestudio.com',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $newUser = User::where('email', 'adminbaru@volumestudio.com')->first();
        $this->assertTrue(Hash::check('secret1234', $newUser->password));
    }

    public function test_super_admin_can_update_team_member(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $member = User::factory()->create([
            'name' => 'Staff Lama',
            'email' => 'staff@volumestudio.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($superAdmin)->put("/settings/users/{$member->id}", [
            'name' => 'Staff Diperbarui',
            'email' => 'staffbaru@volumestudio.com',
            'role' => 'super_admin',
        ]);

        $response->assertRedirect('/settings/users');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'name' => 'Staff Diperbarui',
            'email' => 'staffbaru@volumestudio.com',
            'role' => 'super_admin',
        ]);
    }

    public function test_super_admin_can_toggle_team_member_status(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $member = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        // Nonaktifkan
        $response = $this->actingAs($superAdmin)->patch("/settings/users/{$member->id}/toggle-status");
        $response->assertRedirect('/settings/users');
        $response->assertSessionHas('success');

        $this->assertFalse($member->fresh()->is_active);

        // Aktifkan kembali
        $this->actingAs($superAdmin)->patch("/settings/users/{$member->id}/toggle-status");
        $this->assertTrue($member->fresh()->is_active);
    }

    public function test_super_admin_cannot_deactivate_themselves(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        $response = $this->actingAs($superAdmin)->patch("/settings/users/{$superAdmin->id}/toggle-status");

        $response->assertSessionHas('error');
        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_super_admin_can_delete_team_member(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $member = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($superAdmin)->delete("/settings/users/{$member->id}");

        $response->assertRedirect('/settings/users');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $member->id]);
    }

    public function test_super_admin_cannot_delete_themselves(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)->delete("/settings/users/{$superAdmin->id}");

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_user_can_update_own_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'email' => 'awal@example.com',
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($user)->put('/settings/profile', [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);

        $response->assertRedirect('/settings/users?tab=profile');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);
    }

    public function test_user_can_update_own_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($user)->put('/settings/profile/password', [
            'current_password' => 'password123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertRedirect('/settings/users?tab=profile');
        $response->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_admin_can_access_orders_and_calculator(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $orderResponse = $this->actingAs($admin)->get('/orders');
        $orderResponse->assertStatus(200);

        $calculatorResponse = $this->actingAs($admin)->get('/calculator');
        $calculatorResponse->assertStatus(200);
    }

    public function test_admin_visiting_home_is_redirected_to_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/');
        $response->assertRedirect('/orders');
    }

    public function test_admin_is_forbidden_from_accessing_finance_and_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Finance routes
        $this->actingAs($admin)->get('/finance/incomes')->assertStatus(403);
        $this->actingAs($admin)->get('/finance/expenses')->assertStatus(403);

        // Settings routes
        $this->actingAs($admin)->get('/settings/calculator')->assertStatus(403);
        $this->actingAs($admin)->get('/settings/finance')->assertStatus(403);
        $this->actingAs($admin)->get('/settings/users')->assertStatus(403);
    }
}
