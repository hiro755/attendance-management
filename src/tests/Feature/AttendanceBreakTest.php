<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Carbon\Carbon;

class AttendanceBreakTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function break_in_button_is_visible_after_clock_in()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('休憩入');
    }

    /** @test */
    public function user_can_enter_break_and_status_becomes_resting()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('休憩中');
    }

    /** @test */
    public function break_back_button_is_visible_after_break_in()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('休憩戻');
    }

    /** @test */
    public function user_can_break_back_and_status_becomes_working()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');
        $this->post('/attendance/break-end');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('出勤中');
    }

    /** @test */
    public function user_can_do_multiple_breaks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');
        $this->post('/attendance/break-end');

        $this->post('/attendance/break-in');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('休憩中');
    }

    /** @test */
    public function break_times_are_displayed_in_attendance_list()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');
        $this->post('/attendance/break-end');

        $formattedDate = Carbon::today()->format('Y/m/d');

        $response = $this->get('/attendance/list');

        $response->assertStatus(200);
        $response->assertSee($formattedDate);
        $response->assertSee('休憩');
    }
}