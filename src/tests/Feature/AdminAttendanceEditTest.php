<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAttendanceEditTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
    }

    /** @test */
    public function 勤怠詳細画面の内容が選択した勤怠情報と一致する()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'note' => '勤務中',
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->get(route('admin.attendance.show', $attendance->id));

        $response->assertStatus(200)
            ->assertSee($user->name)
            ->assertSee('勤務中');
    }

    /** @test */
    public function 出勤時間が退勤時間より後ならバリデーションエラー()
    {
        $attendance = Attendance::factory()->create();

        $response = $this->actingAs($this->admin, 'admin')
            ->from(route('admin.attendance.show', $attendance->id))
            ->put(route('admin.attendance.update', $attendance->id), [
                'clock_in' => '18:00',
                'clock_out' => '17:00',
                'note' => '修正テスト',
            ]);

        $response->assertStatus(302)
            ->assertSessionHasErrors(['clock_out']);
    }

    /** @test */
    public function 休憩開始時間が退勤時間より後ならバリデーションエラー()
    {
        $attendance = Attendance::factory()->create();

        $response = $this->actingAs($this->admin, 'admin')
            ->from(route('admin.attendance.show', $attendance->id))
            ->put(route('admin.attendance.update', $attendance->id), [
                'clock_in' => '09:00',
                'clock_out' => '18:00',
                'break_start' => '19:00',
                'note' => '修正テスト',
            ]);

        $response->assertStatus(302)
            ->assertSessionHasErrors(['break_start']);
    }

    /** @test */
    public function 休憩終了時間が退勤時間より後ならバリデーションエラー()
    {
        $attendance = Attendance::factory()->create();

        $response = $this->actingAs($this->admin, 'admin')
            ->from(route('admin.attendance.show', $attendance->id))
            ->put(route('admin.attendance.update', $attendance->id), [
                'clock_in' => '09:00',
                'clock_out' => '18:00',
                'break_end' => '19:00',
                'note' => '修正テスト',
            ]);

        $response->assertStatus(302)
            ->assertSessionHasErrors(['break_end']);
    }

    /** @test */
    public function 備考欄が空ならバリデーションエラー()
    {
        $attendance = Attendance::factory()->create();

        $response = $this->actingAs($this->admin, 'admin')
            ->from(route('admin.attendance.show', $attendance->id))
            ->put(route('admin.attendance.update', $attendance->id), [
                'clock_in' => '09:00',
                'clock_out' => '18:00',
                'note' => '',
            ]);

        $response->assertStatus(302)
            ->assertSessionHasErrors(['note']);
    }
}