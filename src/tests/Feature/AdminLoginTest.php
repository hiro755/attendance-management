<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => '管理者ユーザー',
            'email' => 'admin@example.com',
            'password' => Hash::make('adminpass123'),
            'email_verified_at' => now(),
        ]);
    }

    /** @test */
    public function email_is_required_for_admin()
    {
        $response = $this->post('/admin/login', [
            'email' => '',
            'password' => 'adminpass123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function password_is_required_for_admin()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function admin_login_fails_with_wrong_credentials()
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors();
        $this->assertGuest('admin');
    }

    /** @test */
    public function admin_can_login_successfully()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'adminpass123',
        ]);

        $response->assertRedirect('/admin/attendance/list');
        $this->assertAuthenticatedAs($this->admin, 'admin');
    }
}