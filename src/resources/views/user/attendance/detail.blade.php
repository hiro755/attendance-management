@extends('layouts.user')

@section('title', '勤怠詳細')

@section('content')
<div class="attendance-page-wrapper">
    <div class="attendance-title">勤怠詳細</div>

    @php
        $req = $attendance->requestApplication;
        $isPending = ($req && $req->status === 'pending');

        $break1_start = $attendance->breakTimes[0]->start ?? null;
        $break1_end   = $attendance->breakTimes[0]->end ?? null;

        $break2_start = $attendance->breakTimes[1]->start ?? null;
        $break2_end   = $attendance->breakTimes[1]->end ?? null;

        $pending_b2_start = $req->break2_start ?? $break2_start;
        $pending_b2_end   = $req->break2_end ?? $break2_end;

        $hasBreak2 = $pending_b2_start && $pending_b2_end;
    @endphp

    @if($errors->any())
        <div class="error-summary">
            <ul>
                @foreach($errors->all() as $error)
                    <li class="error">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @unless($isPending)
        <form action="{{ route('attendance.request.store') }}" method="POST">
            @csrf
            <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">
    @endunless

    <div class="attendance-card">

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">名前</div>
                <div class="value">
                    <span class="plain-text bold">{{ $attendance->user->name }}</span>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">日付</div>
                <div class="value date-flex">
                    <div class="date-wrapper">
                        <span class="plain-text bold">
                            {{ \Carbon\Carbon::parse($attendance->work_date)->format('Y年') }}
                        </span>
                    </div>
                    <div class="date-wrapper">
                        <span class="plain-text bold">
                            {{ \Carbon\Carbon::parse($attendance->work_date)->format('n月j日') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">出勤・退勤</div>
                <div class="value time-flex">
                    @if ($isPending)
                        <div class="readonly-box">{{ formatTime($req->clock_in ?? $attendance->clock_in) }}</div>
                        <span class="tilde">〜</span>
                        <div class="readonly-box">{{ formatTime($req->clock_out ?? $attendance->clock_out) }}</div>
                    @else
                        <div class="text-box">
                            <input type="text" name="clock_in" value="{{ old('clock_in', formatTime($attendance->clock_in)) }}">
                            @error('clock_in')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <span class="tilde">〜</span>
                        <div class="text-box">
                            <input type="text" name="clock_out" value="{{ old('clock_out', formatTime($attendance->clock_out)) }}">
                            @error('clock_out')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="attendance-row">
            <div class="row-content">
                <div class="label">休憩</div>
                <div class="value time-flex">
                    @if ($isPending)
                        <div class="readonly-box">{{ formatTime($req->break1_start ?? $break1_start) }}</div>
                        <span class="tilde">〜</span>
                        <div class="readonly-box">{{ formatTime($req->break1_end ?? $break1_end) }}</div>
                    @else
                        <div class="text-box">
                            <input type="text" name="break1_start" value="{{ old('break1_start', formatTime($break1_start)) }}">
                            @error('break1_start')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <span class="tilde">〜</span>
                        <div class="text-box">
                            <input type="text" name="break1_end" value="{{ old('break1_end', formatTime($break1_end)) }}">
                            @error('break1_end')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @unless($isPending)
            <div class="attendance-row">
                <div class="row-content">
                    <div class="label">休憩2</div>
                    <div class="value time-flex">
                        <div class="text-box">
                            <input type="text" name="break2_start" value="{{ old('break2_start', formatTime($break2_start)) }}">
                            @error('break2_start')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <span class="tilde">〜</span>
                        <div class="text-box">
                            <input type="text" name="break2_end" value="{{ old('break2_end', formatTime($break2_end)) }}">
                            @error('break2_end')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        @endunless

        <div class="attendance-row note-row">
            <div class="row-content">
                <div class="label">備考</div>
                <div class="value">
                    @if ($isPending)
                        <span class="plain-text">{{ $req->reason ?? $attendance->note }}</span>
                    @else
                        <textarea class="text-area" name="note">{{ old('note', $attendance->note) }}</textarea>
                        @error('note')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
            </div>
        </div>

    </div>

    @unless($isPending)
        <div class="submit-button-outside">
            <button type="submit" class="btn-modify">修正</button>
        </div>
        </form>
    @endunless

    @if ($isPending)
        <div class="pending-message">
            ※承認待ちのため修正はできません。
        </div>
    @endif
</div>
@endsection