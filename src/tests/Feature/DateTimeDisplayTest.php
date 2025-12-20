<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Carbon\Carbon;

class DateTimeDisplayTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function current_datetime_is_displayed_correctly_on_attendance_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $formattedDate = Carbon::now()->isoFormat('YYYY年MM月DD日（ddd）', 'ja');
        $formattedTime = Carbon::now()->format('H:i');

        $response = $this->get('/attendance');

        $response->assertStatus(200);
        $response->assertSee($formattedDate);
        $response->assertSee($formattedTime);
    }
}