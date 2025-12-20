<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\DetailRequest;
use App\Models\Attendance;
use App\Models\RequestApplication;
use Carbon\Carbon;

class StampCorrectionRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $pendingRequests = RequestApplication::with(['attendance', 'user'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $approvedRequests = RequestApplication::with(['attendance', 'user'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->orderByDesc('created_at')
            ->get();

        return view('user.attendance.request', compact('pendingRequests', 'approvedRequests'));
    }

    public function store(DetailRequest $request)
    {
        $validated = $request->validated();

        $attendance = Attendance::with('requestApplication', 'breakTimes')
            ->findOrFail($validated['attendance_id']);

        if (
            $attendance->requestApplication &&
            $attendance->requestApplication->status === 'pending'
        ) {
            return redirect()
                ->back()
                ->withErrors(['status' => '承認待ちのため修正はできません。'])
                ->withInput();
        }

        $attendance->clock_in  = $validated['clock_in'] ?? null;
        $attendance->clock_out = $validated['clock_out'] ?? null;
        $attendance->note      = $validated['note'] ?? null;
        $attendance->save();

        $breakTimes = $attendance->breakTimes ?? [];

        if (isset($breakTimes[0])) {
            $breakTimes[0]->start = $validated['break1_start'] ?? null;
            $breakTimes[0]->end   = $validated['break1_end'] ?? null;
            $breakTimes[0]->save();
        } elseif ($validated['break1_start'] || $validated['break1_end']) {
            $attendance->breakTimes()->create([
                'start' => $validated['break1_start'],
                'end'   => $validated['break1_end'],
            ]);
        }

        if (isset($breakTimes[1])) {
            $breakTimes[1]->start = $validated['break2_start'] ?? null;
            $breakTimes[1]->end   = $validated['break2_end'] ?? null;
            $breakTimes[1]->save();
        } elseif ($validated['break2_start'] || $validated['break2_end']) {
            $attendance->breakTimes()->create([
                'start' => $validated['break2_start'],
                'end'   => $validated['break2_end'],
            ]);
        }

        RequestApplication::updateOrCreate(
            ['attendance_id' => $attendance->id],
            [
                'user_id'            => $attendance->user_id,
                'reason'             => $validated['note'] ?? '修正理由なし',
                'applied_at'         => now(),
                'status'             => 'pending',

                'clock_in_after'      => $validated['clock_in'] ?? null,
                'clock_out_after'     => $validated['clock_out'] ?? null,

                'break_start_1_after' => $validated['break1_start'] ?? null,
                'break_end_1_after'   => $validated['break1_end'] ?? null,

                'break_start_2_after' => $validated['break2_start'] ?? null,
                'break_end_2_after'   => $validated['break2_end'] ?? null,

                'note_after'          => $validated['note'] ?? null,
            ]
        );

        $month = Carbon::parse($attendance->work_date)->format('Y-m');

        return redirect()
            ->to(route('attendance.list') . '?month=' . $month)
            ->with('status', '修正申請を保存しました。');
    }
}