<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Carbon\Carbon;

class AttendanceClockInTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function attendance_button_is_visible_for_kimugai_user()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('出勤');
    }

    /** @test */
    public function user_can_clock_in_and_status_becomes_shukkintyuu()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/attendance');

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('出勤中');
    }

    /** @test */
    public function user_cannot_clock_in_twice()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');
        $this->post('/attendance/break-end');
        $this->post('/attendance/checkout');

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertDontSee('出勤');
    }

    /** @test */
    public function clock_in_time_is_displayed_in_list()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/attendance');

        $today = Carbon::today()->format('Y/m/d');

        $response = $this->get('/attendance/list');

        $response->assertStatus(200);
        $response->assertSee($today);
    }
}