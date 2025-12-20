<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date') ?? Carbon::today()->toDateString();

        $attendances = User::where('name', '!=', '管理者')
            ->with([
                'attendances' => function ($query) use ($date) {
                    $query->whereDate('work_date', $date)
                        ->with('breakTimes');
                }
            ])
            ->get();

        return view('admin.attendance.list', compact('attendances', 'date'));
    }

    public function show($id)
    {
        $attendance = Attendance::with('user', 'breakTimes')->findOrFail($id);
        return view('admin.attendance.detail', compact('attendance'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::with('breakTimes')->findOrFail($id);

        $validator = Validator::make(
            $request->all(),
            [
                'clock_in'    => ['required', 'date_format:H:i'],
                'clock_out'   => ['required', 'date_format:H:i', 'after:clock_in'],
                'break_start' => ['nullable', 'date_format:H:i'],
                'break_end'   => ['nullable', 'date_format:H:i'],
                'note'        => ['required', 'string'],
            ]
        );

        $validator->after(function ($validator) use ($request) {
            if (!$request->filled('clock_out')) return;

            $clockOut = Carbon::createFromFormat('H:i', $request->clock_out);

            if ($request->filled('break_start') &&
                Carbon::createFromFormat('H:i', $request->break_start)->gt($clockOut)) {
                $validator->errors()->add('break_start', '休憩開始時間が退勤時間より後です');
            }

            if ($request->filled('break_end') &&
                Carbon::createFromFormat('H:i', $request->break_end)->gt($clockOut)) {
                $validator->errors()->add('break_end', '休憩終了時間が退勤時間より後です');
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $attendance->update([
            'clock_in'  => $request->clock_in,
            'clock_out' => $request->clock_out,
            'note'      => $request->note,
        ]);

        if ($request->filled('break_start') && $request->filled('break_end')) {
            $attendance->breakTimes()->updateOrCreate(
                ['attendance_id' => $attendance->id, 'order' => 1],
                ['start' => $request->break_start, 'end' => $request->break_end]
            );
        }

        return redirect()->route('admin.attendance.list');
    }
}