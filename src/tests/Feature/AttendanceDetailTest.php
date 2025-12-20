<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;

class AttendanceDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function createAttendanceDetail(User $user)
    {
        $attendance = Attendance::create([
            'user_id'   => $user->id,
            'work_date' => Carbon::today()->toDateString(),
            'clock_in'  => Carbon::createFromTime(9, 0),
            'clock_out' => Carbon::createFromTime(18, 30),
        ]);

        $attendance->breakTimes()->create([
            'start' => Carbon::createFromTime(12, 0),
            'end'   => Carbon::createFromTime(13, 0),
        ]);

        return $attendance;
    }

    /** @test */
    public function detail_page_displays_user_name()
    {
        $user = User::factory()->create(['name' => 'テストユーザー']);
        $attendance = $this->createAttendanceDetail($user);

        $this->actingAs($user);
        $response = $this->get('/attendance/detail/' . $attendance->id);

        $response->assertStatus(200);
        $response->assertSee('テストユーザー');
    }

    /** @test */
    public function detail_page_displays_selected_date()
    {
        $user = User::factory()->create();
        $attendance = $this->createAttendanceDetail($user);

        $this->actingAs($user);
        $response = $this->get('/attendance/detail/' . $attendance->id);

        $response->assertStatus(200);
        $response->assertSee(Carbon::today()->format('Y年'));
        $response->assertSee(Carbon::today()->format('n月j日'));
    }

    /** @test */
    public function detail_page_displays_clock_in_and_checkout_times()
    {
        $user = User::factory()->create();
        $attendance = $this->createAttendanceDetail($user);

        $this->actingAs($user);
        $response = $this->get('/attendance/detail/' . $attendance->id);

        $response->assertStatus(200);
        $response->assertSee('09:00');
        $response->assertSee('18:30');
    }

    /** @test */
    public function detail_page_displays_break_times()
    {
        $user = User::factory()->create();
        $attendance = $this->createAttendanceDetail($user);

        $this->actingAs($user);
        $response = $this->get('/attendance/detail/' . $attendance->id);

        $response->assertStatus(200);
        $response->assertSee('12:00');
        $response->assertSee('13:00');
    }
}