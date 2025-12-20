<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class UserInfoTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_see_all_users_info()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $users = User::factory()->count(3)->create(['is_admin' => false]);

        $response = $this->actingAs($admin, 'admin')
            ->get('/admin/staff/list');

        $response->assertStatus(200);

        foreach ($users as $user) {
            $response->assertSee($user->name);
            $response->assertSee($user->email);
        }
    }

    /** @test */
    public function admin_can_see_selected_user_attendance()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user  = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => '2025-12-13',
            'clock_in'  => '09:00:00',
            'clock_out' => '18:00:00',
            'status'    => '退勤済',
            'note'      => '正常勤務',
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->get("/admin/attendance/staff/{$user->id}?month=2025-12");

        $response->assertStatus(200);

        $expectedDate = Carbon::parse($attendance->work_date)->format('m/d');
        $response->assertSee($expectedDate);
    }

    /** @test */
    public function admin_can_navigate_previous_and_next_month()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user  = User::factory()->create();

        $this->actingAs($admin, 'admin');

        $this->get("/admin/attendance/staff/{$user->id}?month=2025-12")
            ->assertStatus(200)
            ->assertSee('2025');

        $this->get("/admin/attendance/staff/{$user->id}?month=2025-11")
            ->assertStatus(200)
            ->assertSee('2025');

        $this->get("/admin/attendance/staff/{$user->id}?month=2026-01")
            ->assertStatus(200)
            ->assertSee('2026');
    }

    /** @test */
    public function admin_can_view_attendance_detail_page()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user  = User::factory()->create();

        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => '2025-12-01',
            'clock_in'  => '09:00:00',
            'clock_out' => '18:00:00',
            'status'    => '退勤済',
            'note'      => '正常勤務',
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->get("/admin/attendance/{$attendance->id}");

        $response->assertStatus(200);

        $response->assertSee('2025年');
        $response->assertSee('12月1日');
    }
}