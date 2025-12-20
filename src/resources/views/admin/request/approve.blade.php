@extends('layouts.admin')

@section('title', '修正申請 詳細')

@section('content')

<div class="attendance-detail-wrapper">
    <h2 class="attendance-title">勤怠詳細</h2>

    <div class="attendance-card">

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">名前</div>
                <div class="value">
                    <span class="readonly-box">{{ $request->user->name }}</span>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">日付</div>
                <div class="value date-align">
                    <span class="readonly-box year-box">
                        {{ \Carbon\Carbon::parse($request->attendance->work_date)->format('Y年') }}
                    </span>
                    <span class="tilde invisible">〜</span>
                    <span class="readonly-box">
                        {{ \Carbon\Carbon::parse($request->attendance->work_date)->format('n月j日') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">出勤・退勤</div>
                <div class="value">
                    <span class="readonly-box">{{ $request->clock_in_after ?? '--:--' }}</span>
                    <span class="tilde">〜</span>
                    <span class="readonly-box">{{ $request->clock_out_after ?? '--:--' }}</span>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">休憩</div>
                <div class="value">
                    <span class="readonly-box">{{ $request->break_start_1_after ?? '--:--' }}</span>
                    <span class="tilde">〜</span>
                    <span class="readonly-box">{{ $request->break_end_1_after ?? '--:--' }}</span>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">休憩2</div>
                <div class="value">
                    @if ($request->break_start_2_after && $request->break_end_2_after)
                        <span class="readonly-box">{{ $request->break_start_2_after }}</span>
                        <span class="tilde">〜</span>
                        <span class="readonly-box">{{ $request->break_end_2_after }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">備考</div>
                <div class="value">
                    <div class="note-display">{{ $request->note_after ?? '-' }}</div>
                </div>
            </div>
        </div>

    </div>

    <div class="submit-button">
        @if ($request->status === 'approved')
            <button class="btn-secondary" disabled>承認済み</button>
        @else
            <form method="POST" action="{{ route('admin.request.approve.post', ['attendance_correct_request_id' => $request->id]) }}">
                @csrf
                <button type="submit" class="btn-primary">承認</button>
            </form>
        @endif
    </div>
</div>
@endsection