<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceEditValidationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function start_time_after_end_time_should_fail_validation()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->from(route('attendance.detail', $attendance->id))
            ->followingRedirects()
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'  => '18:00',
                'clock_out' => '09:00',
                'note'      => '正常勤務',
            ]);

        $response->assertSessionHasErrors(['clock_in']);
        $response->assertSee('出勤時間が不適切な値です');
    }

    /** @test */
    public function break_start_after_end_time_should_fail_validation()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->from(route('attendance.detail', $attendance->id))
            ->followingRedirects()
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'    => '09:00',
                'clock_out'   => '18:00',
                'break_start' => '20:00',
                'break_end'   => '19:30',
                'note'        => '正常勤務',
            ]);

        $response->assertSessionHasErrors(['break_start']);
        $response->assertSee('休憩時間が不適切な値です');
    }

    /** @test */
    public function break_end_after_end_time_should_fail_validation()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->from(route('attendance.detail', $attendance->id))
            ->followingRedirects()
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'    => '09:00',
                'clock_out'   => '18:00',
                'break_start' => '12:00',
                'break_end'   => '19:00',
                'note'        => '正常勤務',
            ]);

        $response->assertSessionHasErrors(['break_end']);
        $response->assertSee('休憩時間もしくは退勤時間が不適切な値です');
    }

    /** @test */
    public function note_is_required_should_fail_validation()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->from(route('attendance.detail', $attendance->id))
            ->followingRedirects()
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'  => '09:00',
                'clock_out' => '18:00',
                'note'      => '',
            ]);

        $response->assertSessionHasErrors(['note']);
        $response->assertSee('備考を記入してください');
    }
}