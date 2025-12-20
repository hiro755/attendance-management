<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AttendanceStatusTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function status_is_勤務外()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee('勤務外');
    }

    /** @test */
    public function status_is_出勤中()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/attendance');

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('出勤中');
    }

    /** @test */
    public function status_is_休憩中()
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
    public function status_is_退勤済()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->post('/attendance');
        $this->post('/attendance/break-in');
        $this->post('/attendance/break-end');
        $this->post('/attendance/checkout');

        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('退勤済');
    }
}