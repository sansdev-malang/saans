<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use App\Support\ComingSoon;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ComingSoonTest extends TestCase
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

    public function test_home_renders_normal_page_when_coming_soon_is_disabled(): void
    {
        config(['glowtide.coming_soon.enabled' => false]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('home');
    }

    public function test_home_renders_shader_coming_soon_when_enabled(): void
    {
        config([
            'glowtide.coming_soon' => [
                'enabled' => true,
                'active_from' => null,
                'active_until' => null,
                'badge_text' => 'Segera Hadir',
                'title' => 'Website Baru Sedang Disiapkan',
                'subtitle' => 'Nantikan pembaruan kami.',
                'shader_palette' => 'aurora',
            ],
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('coming-soon');
        $response->assertSee('Website Baru Sedang Disiapkan');
        $response->assertSee('coming-soon-root');
        $response->assertDontSee('Login Admin');
        $response->assertDontSee('Panel Admin');
    }

    public function test_coming_soon_respects_start_and_end_schedule(): void
    {
        config([
            'glowtide.coming_soon' => [
                'enabled' => true,
                'active_from' => now()->addHour()->toDateTimeString(),
                'active_until' => now()->addDays(2)->toDateTimeString(),
            ],
        ]);

        $this->assertFalse(ComingSoon::isActive());
        $this->assertSame('scheduled', ComingSoon::statusInfo()['state']);

        config([
            'glowtide.coming_soon' => [
                'enabled' => true,
                'active_from' => now()->subHour()->toDateTimeString(),
                'active_until' => now()->addHour()->toDateTimeString(),
            ],
        ]);

        $this->assertTrue(ComingSoon::isActive());
        $this->assertSame('active', ComingSoon::statusInfo()['state']);

        config([
            'glowtide.coming_soon' => [
                'enabled' => true,
                'active_from' => now()->subDays(2)->toDateTimeString(),
                'active_until' => now()->subMinute()->toDateTimeString(),
            ],
        ]);

        $this->assertFalse(ComingSoon::isActive());
        $this->assertSame('expired', ComingSoon::statusInfo()['state']);
    }

    public function test_admin_can_view_preview_and_update_coming_soon_settings(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/coming-soon')
            ->assertStatus(200)
            ->assertSee('Manajemen Halaman Coming Soon');

        $this->actingAs($this->admin)
            ->get('/admin/coming-soon/preview')
            ->assertStatus(200)
            ->assertViewIs('coming-soon')
            ->assertSee('Mode Pratinjau Coming Soon');

        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/coming-soon', [
                'enabled' => '1',
                'active_from' => '2026-12-20T08:00',
                'active_until' => '2026-12-25T17:00',
                'badge_text' => 'Dalam Pemeliharaan',
                'title' => 'Pembaruan Sistem SAANS',
                'subtitle' => 'Kami sedang meningkatkan layanan.',
                'shader_palette' => 'nebula',
                'social_links' => [
                    [
                        'platform' => 'instagram',
                        'label' => 'Instagram',
                        'url' => 'https://instagram.com/saansmalang',
                    ],
                ],
                'maps_links' => [
                    [
                        'label' => 'Kampus PAUD',
                        'url' => 'https://maps.google.com/?q=SAANS+PAUD',
                    ],
                    [
                        'label' => 'Kampus SD & SMP',
                        'url' => 'https://maps.google.com/?q=SAANS+SD+SMP',
                    ],
                ],
            ]);

        $response->assertRedirect('/admin/coming-soon');
        $response->assertSessionHas('status');

        $saved = Content::get('coming_soon');
        $this->assertTrue($saved['enabled']);
        $this->assertSame('2026-12-20T08:00', $saved['active_from']);
        $this->assertSame('2026-12-25T17:00', $saved['active_until']);
        $this->assertSame('Dalam Pemeliharaan', $saved['badge_text']);
        $this->assertSame('nebula', $saved['shader_palette']);
        $this->assertCount(1, $saved['social_links']);
        $this->assertSame('instagram', $saved['social_links'][0]['platform']);
        $this->assertSame('https://instagram.com/saansmalang', $saved['social_links'][0]['url']);
        $this->assertCount(2, $saved['maps_links']);
        $this->assertSame('Kampus PAUD', $saved['maps_links'][0]['label']);
        $this->assertSame('https://maps.google.com/?q=SAANS+SD+SMP', $saved['maps_links'][1]['url']);
    }

    public function test_admin_can_update_coming_soon_gallery_independently(): void
    {
        Content::set('shots', [['img' => 'images/main-only.jpg', 'caption' => 'Main Gallery']], 'gallery');

        $file = UploadedFile::fake()->image('cs-photo.jpg', 800, 600);

        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/coming-soon/gallery', [
                'images' => [
                    [
                        'existing_img' => '',
                        'new_img' => $file,
                        'alt' => 'Foto Khusus Coming Soon',
                    ],
                ],
            ]);

        $response->assertRedirect('/admin/coming-soon');
        $response->assertSessionHas('status');

        $savedComingSoonImages = Content::get('coming_soon_images');
        $this->assertCount(1, $savedComingSoonImages);
        $this->assertSame('Foto Khusus Coming Soon', $savedComingSoonImages[0]['alt']);
        $this->assertStringStartsWith('images/coming_soon_', $savedComingSoonImages[0]['img']);

        $mainGallery = Content::get('shots');
        $this->assertSame('images/main-only.jpg', $mainGallery[0]['img']);

        @unlink(public_path($savedComingSoonImages[0]['img']));
    }

    public function test_admin_can_upload_coming_soon_logo(): void
    {
        $logoFile = UploadedFile::fake()->image('cs-logo.png', 200, 200);

        $response = $this->actingAs($this->admin)
            ->withoutMiddleware(PreventRequestForgery::class)
            ->post('/admin/coming-soon', [
                'enabled' => '1',
                'badge_text' => 'Segera Hadir',
                'title' => 'Coming Soon SAANS',
                'subtitle' => 'Deskripsi singkat.',
                'shader_palette' => 'aurora',
                'logo_bg' => 'transparent',
                'logo_file' => $logoFile,
            ]);

        $response->assertRedirect('/admin/coming-soon');
        $response->assertSessionHas('status');

        $saved = Content::get('coming_soon');
        $this->assertSame('transparent', $saved['logo_bg']);
        $this->assertStringStartsWith('images/coming_soon_logo_', $saved['logo']);
        $this->assertStringEndsWith('.png', $saved['logo']);
        $this->assertFileExists(public_path($saved['logo']));

        @unlink(public_path($saved['logo']));
    }

    public function test_permanent_coming_soon_route_works_even_when_home_toggle_is_disabled(): void
    {
        config([
            'glowtide.coming_soon' => [
                'enabled' => false,
                'title' => 'Info Resmi SAANS',
                'subtitle' => 'Halaman permanen untuk QR Code.',
                'shader_palette' => 'aurora',
            ],
        ]);

        // Home renders normal landing page when disabled
        $this->get('/')
            ->assertStatus(200)
            ->assertViewIs('home');

        // Dedicated permanent URL still renders coming-soon page
        $this->get('/coming-soon')
            ->assertStatus(200)
            ->assertViewIs('coming-soon')
            ->assertSee('Info Resmi SAANS');

        // Admin page renders permanent QR container
        $this->actingAs($this->admin)
            ->get('/admin/coming-soon')
            ->assertStatus(200)
            ->assertSee('cs-qr-container')
            ->assertSee('/coming-soon');
    }
}
