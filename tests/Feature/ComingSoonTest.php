<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use App\Support\ComingSoon;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $response->assertSee('shader-canvas');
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
            ->assertSee('Halaman Coming Soon (Shader)');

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
            ]);

        $response->assertRedirect('/admin/coming-soon');
        $response->assertSessionHas('status');

        $saved = Content::get('coming_soon');
        $this->assertTrue($saved['enabled']);
        $this->assertSame('2026-12-20T08:00', $saved['active_from']);
        $this->assertSame('2026-12-25T17:00', $saved['active_until']);
        $this->assertSame('Dalam Pemeliharaan', $saved['badge_text']);
        $this->assertSame('nebula', $saved['shader_palette']);
    }
}
