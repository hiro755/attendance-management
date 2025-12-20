<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('role', 'user')->take(5)->get();
        $days = 10;

        foreach ($users as $user) {
            for ($i = 0; $i < $days; $i++) {
                $date = Carbon::today()->subDays($i);
                $clockIn = $date->copy()->setTime(9, 0);
                $clockOut = $date->copy()->setTime(18, 0);

                DB::table('attendances')->insert([
                    'user_id'    => $user->id,
                    'work_date'  => $date->toDateString(),
                    'clock_in'   => $clockIn->toTimeString(),
                    'clock_out'  => $clockOut->toTimeString(),
                    'status'     => '退勤済',
                    'note'       => '自動生成データ',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}