<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\RequestApplication;

class AttendanceCorrectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 管理者が承認待ちの修正申請一覧を確認できる
     */
    public function test_admin_can_see_all_pending_requests()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $attendance = Attendance::factory()->create();

        $requests = RequestApplication::factory()
            ->count(2)
            ->create([
                'user_id' => $admin->id,
                'attendance_id' => $attendance->id,
                'status' => 'pending',
                'reason' => '打刻修正申請',
            ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->get('/admin/stamp_correction_request/list');

        $response->assertStatus(200);

        foreach ($requests as $request) {
            $response->assertSee($request->reason);
        }
    }

    /**
     * 管理者が承認済みの修正申請一覧を確認できる
     */
    public function test_admin_can_see_all_approved_requests()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $attendance = Attendance::factory()->create();

        $requests = RequestApplication::factory()
            ->count(2)
            ->create([
                'user_id' => $admin->id,
                'attendance_id' => $attendance->id,
                'status' => 'approved',
                'reason' => '承認済み申請',
            ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->get('/admin/stamp_correction_request/list?tab=approved');

        $response->assertStatus(200);

        foreach ($requests as $request) {
            $response->assertSee($request->reason);
        }
    }

    /**
     * 管理者が修正申請の詳細画面を閲覧できる
     */
    public function test_admin_can_view_request_detail()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $attendance = Attendance::factory()->create();

        $request = RequestApplication::factory()->create([
            'user_id' => $admin->id,
            'attendance_id' => $attendance->id,
            'note_after' => '早退修正の申請です',
        ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->get("/admin/stamp_correction_request/approve/{$request->id}");

        $response->assertStatus(200);
        $response->assertSee('早退修正の申請です');
    }

    /**
     * 管理者が修正申請を承認できる
     */
    public function test_admin_can_approve_request()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $attendance = Attendance::factory()->create();

        $request = RequestApplication::factory()->create([
            'user_id' => $admin->id,
            'attendance_id' => $attendance->id,
            'status' => 'pending',
        ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->post("/admin/stamp_correction_request/approve/{$request->id}");

        $response->assertRedirect();

        $this->assertDatabaseHas('request_applications', [
            'id' => $request->id,
            'status' => 'approved',
        ]);
    }
}