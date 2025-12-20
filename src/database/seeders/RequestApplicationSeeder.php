<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attendance;
use App\Models\RequestApplication;
use Carbon\Carbon;

class RequestApplicationSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            $attendance = Attendance::where('user_id', $user->id)->inRandomOrder()->first();

            if ($attendance) {
                RequestApplication::create([
                    'user_id'       => $user->id,
                    'attendance_id' => $attendance->id,
                    'target_date'   => $attendance->work_date,
                    'reason'        => '打刻修正申請（自動）',
                    'applied_at'    => Carbon::now()->subDays(rand(1, 5)),
                    'status'        => 'approved',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}