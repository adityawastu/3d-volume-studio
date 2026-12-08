<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_open_studio_profile_from_settings(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get('/settings/calculator')
            ->assertOk()
            ->assertSee('href="'.url('/settings/studio').'"', false);

        $this->get('/settings/studio')
            ->assertOk()
            ->assertSee('Profil Studio')
            ->assertSee('value="Volume Studio"', false);
    }

    public function test_super_admin_can_save_studio_profile(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $profile = [
            'name' => 'Nusantara 3D',
            'email' => 'studio@example.com',
            'phone' => '+62 812-3456-7890',
            'address' => 'Jakarta Selatan',
        ];

        $this->actingAs($superAdmin)->get('/settings/studio')->assertOk();

        $this->put('/settings/studio', $profile)
            ->assertRedirect('/settings/studio')
            ->assertSessionHas('success');

        $this->get('/settings/studio')
            ->assertOk()
            ->assertViewHas('studioProfile', $profile)
            ->assertSee('Jakarta Selatan');
    }

    public function test_super_admin_can_clear_optional_profile_fields(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->put('/settings/studio', [
            'name' => 'Nusantara 3D',
            'email' => 'studio@example.com',
            'phone' => '+62 812-3456-7890',
            'address' => 'Jakarta Selatan',
        ])->assertRedirect('/settings/studio');

        $this->put('/settings/studio', [
            'name' => 'Nusantara 3D',
            'email' => '',
            'phone' => '',
            'address' => '',
        ])->assertRedirect('/settings/studio');

        $this->get('/settings/studio')
            ->assertOk()
            ->assertViewHas('studioProfile', [
                'name' => 'Nusantara 3D',
                'email' => null,
                'phone' => null,
                'address' => null,
            ]);
    }

    public function test_invalid_profile_is_rejected_and_form_remains_accessible(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from('/settings/studio')
            ->put('/settings/studio', ['name' => ' ', 'email' => ['invalid']])
            ->assertRedirect('/settings/studio')
            ->assertSessionHasErrors(['name', 'email']);

        $this->get('/settings/studio')->assertOk();
        $this->assertDatabaseMissing('settings', ['key' => 'studio_profile']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/settings/studio')->assertRedirect('/login');
        $this->put('/settings/studio', ['name' => 'Studio Baru'])->assertRedirect('/login');
    }

    public function test_admin_cannot_view_or_change_studio_profile(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/settings/studio')->assertForbidden();
        $this->put('/settings/studio', ['name' => 'Studio Baru'])->assertForbidden();
        $this->assertDatabaseMissing('settings', ['key' => 'studio_profile']);
    }
}
