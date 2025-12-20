<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Attendance;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition()
    {
        $date = Carbon::today()->subDays(rand(0, 30));

        $clockIn = $date->copy()->setTime(9, 0);
        $clockOut = $date->copy()->setTime(18, 0);

        $breakStart = $date->copy()->setTime(12, 0);
        $breakEnd = $date->copy()->setTime(13, 0);

        return [
            'user_id'     => User::factory(),

            'work_date'   => $date->toDateString(),

            'clock_in'    => $clockIn->toTimeString(),
            'clock_out'   => $clockOut->toTimeString(),

            'break_start' => $breakStart->toTimeString(),
            'break_end'   => $breakEnd->toTimeString(),

            'status'      => '退勤済',
            'note'        => '正常勤務',
        ];
    }
}