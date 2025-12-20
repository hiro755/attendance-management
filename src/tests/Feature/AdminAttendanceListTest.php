<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Admin;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AdminAttendanceListTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::factory()->create();
    }

    /** @test */
    public function 管理者は当日の全ユーザーの勤怠情報を確認できる()
    {
        $today = Carbon::today()->toDateString();
        $users = User::factory(3)->create();

        foreach ($users as $user) {
            Attendance::factory()->create([
                'user_id'   => $user->id,
                'work_date' => $today,
            ]);
        }

        $response = $this->actingAs($this->admin, 'admin')
            ->get('/admin/attendance/list?date=' . $today);

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSee($user->name);
        }
    }

    /** @test */
    public function 勤怠一覧画面に現在の日付が表示される()
    {
        $today = Carbon::today()->toDateString();

        $response = $this->actingAs($this->admin, 'admin')
            ->get('/admin/attendance/list');

        $response->assertStatus(200);
        $response->assertSee($today);
    }

    /** @test */
    public function 前日ボタンで前日の勤怠情報が表示される()
    {
        $yesterday = Carbon::yesterday()->toDateString();
        $user = User::factory()->create();

        Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => $yesterday,
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->get('/admin/attendance/list?date=' . $yesterday);

        $response->assertStatus(200);
        $response->assertSee($yesterday);
        $response->assertSee($user->name);
    }

    /** @test */
    public function 翌日ボタンで翌日の勤怠情報が表示される()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        $user = User::factory()->create();

        Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => $tomorrow,
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->get('/admin/attendance/list?date=' . $tomorrow);

        $response->assertStatus(200);
        $response->assertSee($tomorrow);
        $response->assertSee($user->name);
    }
}