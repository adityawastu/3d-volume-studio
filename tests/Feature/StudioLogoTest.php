<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudioLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_uses_the_default_favicon_until_a_logo_is_uploaded(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('type="image/svg+xml"', false);
    }

    public function test_super_admin_can_publish_a_cropped_logo_for_the_site(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->image('crop.png', 256, 256),
        ])->assertRedirect('/settings/studio')->assertSessionHas('success');

        $logoUrl = $this->publishedLogoUrl();

        $this->get('/settings/studio')
            ->assertOk()
            ->assertSee('href="'.$logoUrl.'"', false)
            ->assertSee('src="'.$logoUrl.'"', false);
        $this->post('/logout');

        $response = $this->get($logoUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeaderMissing('Set-Cookie');
        [$width, $height, $type] = getimagesizefromstring($response->getContent());
        $this->assertSame([256, 256, IMAGETYPE_PNG], [$width, $height, $type]);
        $this->get($logoUrl, ['If-None-Match' => $response->headers->get('ETag')])->assertNotModified();
        $this->get('/login')
            ->assertOk()
            ->assertSee('href="'.$logoUrl.'"', false)
            ->assertSee('src="'.$logoUrl.'"', false);
    }

    public function test_replacement_updates_the_favicon_url(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->image('first.png', 256, 256),
        ])->assertRedirect('/settings/studio');
        $firstUrl = $this->publishedLogoUrl();

        $image = imagecreatetruecolor(256, 256);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 255, 255, 255, 127));
        imagefilledellipse($image, 128, 128, 160, 160, imagecolorallocate($image, 41, 56, 145));
        ob_start();
        imagepng($image);
        $replacement = ob_get_clean();

        $this->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->createWithContent('replacement.png', $replacement),
        ])->assertRedirect('/settings/studio');

        $currentUrl = $this->publishedLogoUrl();
        $this->assertNotSame($firstUrl, $currentUrl);
        $this->assertDatabaseCount('studio_logos', 1);
        $this->get($firstUrl)->assertNotFound();
        $response = $this->get($currentUrl)->assertOk();
        $saved = imagecreatefromstring($response->getContent());
        $this->assertSame(127, (imagecolorat($saved, 0, 0) >> 24) & 127);
    }

    public function test_invalid_upload_preserves_the_current_logo(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->image('crop.png', 256, 256),
        ])->assertRedirect('/settings/studio');
        $logoUrl = $this->publishedLogoUrl();

        $this->from('/settings/studio')->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->image('uncropped.png', 128, 256),
        ])->assertRedirect('/settings/studio')->assertSessionHasErrors('logo');

        $this->from('/settings/studio')->put('/settings/studio/logo', [
            'logo' => UploadedFile::fake()->createWithContent('not-a-logo.png', 'not a PNG'),
        ])->assertRedirect('/settings/studio')->assertSessionHasErrors('logo');

        $this->assertSame($logoUrl, $this->publishedLogoUrl());
        $this->get($logoUrl)->assertOk();
    }

    public function test_only_super_admins_can_upload_a_studio_logo(): void
    {
        $this->put('/settings/studio/logo')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->put('/settings/studio/logo', ['logo' => UploadedFile::fake()->image('crop.png', 256, 256)])
            ->assertForbidden();

        $this->assertDatabaseCount('studio_logos', 0);
    }

    private function publishedLogoUrl(): string
    {
        return url('/studio-logo/'.DB::table('studio_logos')->value('version').'.png');
    }
}
