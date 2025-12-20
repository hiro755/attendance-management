<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{

    public function monthly($id, Request $request)
    {
        $staff = User::findOrFail($id);
        $month = $request->input('month') ?? now()->format('Y-m');
        $date = Carbon::createFromFormat('Y-m', $month);

        $attendances = Attendance::where('user_id', $id)
            ->whereMonth('work_date', $date->month)
            ->whereYear('work_date', $date->year)
            ->orderBy('work_date')
            ->get();

        return view('admin.attendance.monthly', [
            'staff' => $staff,
            'attendances' => $attendances,
            'currentMonth' => $date,
            'prevMonth' => $date->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $date->copy()->addMonth()->format('Y-m'),
        ]);
    }

    public function downloadCsv($id, Request $request)
    {
        $staff = User::findOrFail($id);
        $month = $request->input('month') ?? now()->format('Y-m');
        $date = Carbon::createFromFormat('Y-m', $month);

        $attendances = Attendance::where('user_id', $id)
            ->whereMonth('work_date', $date->month)
            ->whereYear('work_date', $date->year)
            ->orderBy('work_date')
            ->get();

        $csvFileName = "{$staff->name}_{$date->format('Y_m')}_attendance.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$csvFileName\"",
        ];

        $callback = function () use ($attendances) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['日付', '出勤時刻', '退勤時刻', '休憩時間(分)', '勤務時間(分)']);

            foreach ($attendances as $attendance) {
                $workMinutes = 0;
                if ($attendance->clock_in && $attendance->clock_out) {
                    $start = Carbon::parse($attendance->clock_in);
                    $end = Carbon::parse($attendance->clock_out);
                    $workMinutes = $end->diffInMinutes($start) - $attendance->break_duration;
                }

                fputcsv($handle, [
                    $attendance->work_date,
                    $attendance->clock_in ?? '',
                    $attendance->clock_out ?? '',
                    $attendance->break_duration ?? 0,
                    $workMinutes,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}