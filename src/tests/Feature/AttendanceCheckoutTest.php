<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Carbon\Carbon;

class AttendanceCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function checkout_button_is_visible_after_clock_in()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('退勤');
    }

    /** @test */
    public function user_can_checkout_and_status_becomes_checked_out()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/checkout');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('退勤済');
    }

    /** @test */
    public function checkout_time_is_displayed_in_attendance_list()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/checkout');

        $today = Carbon::today()->format('Y/m/d');

        $response = $this->get('/attendance/list');

        $response->assertStatus(200);
        $response->assertSee($today);
        $response->assertSee('退勤');
    }
}