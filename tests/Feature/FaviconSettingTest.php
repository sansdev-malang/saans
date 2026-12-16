<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FaviconSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@saans.sch.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_can_view_and_update_favicon_path(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/general')
            ->assertStatus(200)
            ->assertSee('Favicon Website');

        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/general', [
                'name' => 'SAANS',
                'title' => 'Sekolah Alam Anak Saleh',
                'description' => 'Deskripsi sekolah.',
                'email' => 'info@saans.sch.id',
                'press_email' => 'ppdb@saans.sch.id',
                'press_phone' => '0341-404000',
                'favicon' => 'images/custom-favicon.png',
            ]);

        $response->assertRedirect('/admin/general');
        $response->assertSessionHas('status');

        $saved = Content::get('site');
        $this->assertSame('images/custom-favicon.png', $saved['favicon']);
    }

    public function test_admin_can_upload_favicon_file(): void
    {
        $file = UploadedFile::fake()->image('site-icon.png', 64, 64);

        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/general', [
                'name' => 'SAANS',
                'title' => 'Sekolah Alam Anak Saleh',
                'description' => 'Deskripsi sekolah.',
                'email' => 'info@saans.sch.id',
                'favicon_file' => $file,
            ]);

        $response->assertRedirect('/admin/general');

        $saved = Content::get('site');
        $this->assertStringStartsWith('images/favicon_', $saved['favicon']);
        $this->assertStringEndsWith('.png', $saved['favicon']);

        $uploadedPath = public_path($saved['favicon']);
        $this->assertFileExists($uploadedPath);

        @unlink($uploadedPath);
    }

    public function test_public_layout_renders_configured_favicon(): void
    {
        config(['glowtide.coming_soon.enabled' => false]);
        config(['glowtide.site.favicon' => 'images/custom-tab-icon.png']);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('images/custom-tab-icon.png');
    }

    public function test_admin_can_set_dark_green_favicon_background(): void
    {
        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/general', [
                'name' => 'SAANS',
                'title' => 'Sekolah Alam Anak Saleh',
                'description' => 'Deskripsi sekolah.',
                'email' => 'info@saans.sch.id',
                'favicon' => 'images/header.png',
                'favicon_bg' => 'dark',
            ]);

        $response->assertRedirect('/admin/general');

        $saved = Content::get('site');
        $this->assertSame('dark', $saved['favicon_bg']);
        $this->assertNotEmpty($saved['favicon_rendered']);
        $this->assertFileExists(public_path($saved['favicon_rendered']));

        $svgContent = file_get_contents(public_path($saved['favicon_rendered']));
        $this->assertStringContainsString('#022C22', $svgContent);

        @unlink(public_path($saved['favicon_rendered']));
    }
}
