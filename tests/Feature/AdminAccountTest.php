<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Administrator SAANS',
            'email' => 'admin@saans.sch.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_can_view_account_settings_page(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/account')
            ->assertStatus(200)
            ->assertSee('Pengaturan Akun Admin');
    }

    public function test_admin_can_update_profile_name_and_email(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/account/profile', [
                'name' => 'Super Admin SAANS',
                'email' => 'superadmin@saans.sch.id',
            ]);

        $response->assertRedirect('/admin/account');
        $response->assertSessionHas('status');

        $this->admin->refresh();
        $this->assertSame('Super Admin SAANS', $this->admin->name);
        $this->assertSame('superadmin@saans.sch.id', $this->admin->email);
    }

    public function test_admin_cannot_update_password_with_wrong_current_password(): void
    {
        $response = $this->actingAs($this->admin)
            ->from('/admin/account')
            ->post('/admin/account/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-secret-123',
                'password_confirmation' => 'new-secret-123',
            ]);

        $response->assertRedirect('/admin/account');
        $response->assertSessionHasErrors('current_password');
    }

    public function test_admin_can_update_password_and_login_with_new_credentials(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/account/password', [
                'current_password' => 'password',
                'password' => 'new-secret-123',
                'password_confirmation' => 'new-secret-123',
            ]);

        $response->assertRedirect('/admin/account');
        $response->assertSessionHas('status');

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'admin@saans.sch.id',
            'password' => 'new-secret-123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($this->admin);
    }
}
