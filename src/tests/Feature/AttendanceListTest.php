<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceListTest extends TestCase
{
    use RefreshDatabase;

    protected function createAttendanceRecords(User $user, array $dates)
    {
        foreach ($dates as $date) {
            Attendance::create([
                'user_id'    => $user->id,
                'work_date'  => $date->copy()->toDateString(),
                'start_time' => $date->copy()->setTime(9, 0),
            ]);
        }
    }

    /** @test */
    public function user_attendance_records_are_shown()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $dates = [
            Carbon::today(),
            Carbon::yesterday(),
        ];

        $this->createAttendanceRecords($user, $dates);

        $response = $this->get('/attendance/list');

        $response->assertStatus(200);

        foreach ($dates as $date) {
            $response->assertSee($date->format('Y/m/d'));
        }
    }

    /** @test */
    public function current_month_is_displayed_by_default()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $today = Carbon::today();
        $this->createAttendanceRecords($user, [$today]);

        $response = $this->get('/attendance/list');

        $response->assertStatus(200);
        $response->assertSee($today->format('Y年n月'));
    }

    /** @test */
    public function previous_month_navigation()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $lastMonth = Carbon::today()->subMonth();
        $this->createAttendanceRecords($user, [$lastMonth]);

        $response = $this->get('/attendance/list?month=' . $lastMonth->format('Y-m'));

        $response->assertStatus(200);
        $response->assertSee($lastMonth->format('Y/m/d'));
    }

    /** @test */
    public function next_month_navigation()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $nextMonth = Carbon::today()->addMonth();
        $this->createAttendanceRecords($user, [$nextMonth]);

        $response = $this->get('/attendance/list?month=' . $nextMonth->format('Y-m'));

        $response->assertStatus(200);
        $response->assertSee($nextMonth->format('Y/m/d'));
    }

    /** @test */
    public function detail_button_redirects_to_detail_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::create([
            'user_id'    => $user->id,
            'work_date'  => Carbon::today()->toDateString(),
            'start_time' => Carbon::today()->setTime(9, 0),
        ]);

        $response = $this->get('/attendance/detail/' . $attendance->id);

        $response->assertStatus(200);
        $response->assertSee('出勤');
    }
}