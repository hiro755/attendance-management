<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        $todayRecord = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', Carbon::today())
            ->first();

        if ($todayRecord?->on_break) {
            return view('user.attendance.break', compact('todayRecord'));
        }

        if ($todayRecord?->clock_out) {
            return view('user.attendance.checked_out', compact('todayRecord'));
        }

        if ($todayRecord?->clock_in) {
            return view('user.attendance.working', compact('todayRecord'));
        }

        return view('user.attendance.index');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', Carbon::today())
            ->first();

        if ($existing) {
            return redirect()->route('attendance.create')
                ->with('error', 'すでに出勤しています。');
        }

        Attendance::create([
            'user_id'   => $user->id,
            'work_date' => Carbon::today(),
            'clock_in'  => Carbon::now(),
            'status'    => '出勤中',
        ]);

        return redirect()->route('attendance.create')
            ->with('success', '出勤しました。');
    }

    public function breakIn()
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('work_date', Carbon::today())
            ->first();

        if (!$attendance || !$attendance->clock_in || $attendance->clock_out) {
            return redirect()->route('attendance.create')
                ->with('error', '休憩できる状態ではありません。');
        }

        if ($attendance->on_break) {
            return redirect()->route('attendance.create')
                ->with('error', 'すでに休憩中です。');
        }

        $attendance->update([
            'break_start' => Carbon::now(),
            'on_break'    => true,
            'status'      => '休憩中',
        ]);

        return view('user.attendance.break', compact('attendance'));
    }

    public function breakEnd()
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('work_date', Carbon::today())
            ->first();

        if (!$attendance || !$attendance->on_break || !$attendance->break_start) {
            return redirect()->route('attendance.create')
                ->with('error', '休憩から戻れません。');
        }

        $breakStart   = Carbon::parse($attendance->break_start);
        $breakEnd     = Carbon::now();
        $breakMinutes = $breakEnd->diffInMinutes($breakStart);

        BreakTime::create([
            'attendance_id' => $attendance->id,
            'start'         => $breakStart->format('H:i'),
            'end'           => $breakEnd->format('H:i'),
        ]);

        $attendance->update([
            'break_duration' => $attendance->break_duration + $breakMinutes,
            'break_start'    => null,
            'on_break'       => false,
            'status'         => '出勤中',
        ]);

        return redirect()->route('attendance.create')
            ->with('success', '休憩から戻りました。');
    }

    public function checkout()
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('work_date', Carbon::today())
            ->first();

        if (!$attendance || !$attendance->clock_in || $attendance->clock_out) {
            return redirect()->route('attendance.create')
                ->with('error', '退勤できる状態ではありません。');
        }

        if ($attendance->on_break) {
            return redirect()->route('attendance.create')
                ->with('error', '休憩中は退勤できません。');
        }

        $attendance->update([
            'clock_out' => Carbon::now(),
            'status'    => '退勤済',
        ]);

        return view('user.attendance.checked_out', compact('attendance'));
    }

    public function index(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $attendances = Attendance::where('user_id', Auth::id())
            ->whereBetween('work_date', [$start, $end])
            ->orderBy('work_date')
            ->get();

        return view('user.attendance.list', [
            'attendances'  => $attendances,
            'currentMonth' => $month,
        ]);
    }

    public function show($id)
    {
        $attendance = Attendance::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('user.attendance.detail', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        if (Auth::id() !== $attendance->user_id) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'clock_in'    => 'required|date_format:H:i|before_or_equal:clock_out',
            'clock_out'   => 'required|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i|before_or_equal:break_end',
            'break_end'   => 'nullable|date_format:H:i|before_or_equal:clock_out',
            'note'        => 'required|string',
        ], [
            'clock_in.before_or_equal'    => '出勤時間が不適切な値です',
            'break_start.before_or_equal' => '休憩時間が不適切な値です',
            'break_end.before_or_equal'   => '休憩時間もしくは退勤時間が不適切な値です',
            'note.required'               => '備考を記入してください',
        ]);

        if ($validator->fails()) {
            $errors = new ViewErrorBag();
            $errors->put('default', new MessageBag($validator->errors()->toArray()));
            session()->flash('errors', $errors);

            return response()->view(
                'user.attendance.detail',
                [
                    'attendance' => $attendance,
                    'errors'     => $validator->errors(),
                ],
                200
            );
        }

        $attendance->update([
            'clock_in'    => $request->clock_in,
            'clock_out'   => $request->clock_out,
            'break_start' => $request->break_start,
            'break_end'   => $request->break_end,
            'note'        => $request->note,
        ]);

        return redirect()
            ->route('attendance.detail', $attendance->id)
            ->with('success', '勤怠情報を修正しました。');
    }
}