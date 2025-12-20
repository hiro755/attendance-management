@extends('layouts.admin')

@section('title', '勤怠詳細')

@section('content')
<div class="attendance-page-wrapper">
    <div class="attendance-title">勤怠詳細</div>

    <form action="{{ route('admin.attendance.update', $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')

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
                            <span class="plain-text bold">{{ \Carbon\Carbon::parse($attendance->work_date)->format('Y年') }}</span>
                        </div>
                        <div class="date-wrapper">
                            <span class="plain-text bold">{{ \Carbon\Carbon::parse($attendance->work_date)->format('n月j日') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="attendance-row">
                <div class="row-content">
                    <div class="label">出勤・退勤</div>
                    <div class="value">
                        <div class="text-box">
                            <input type="text" name="clock_in"
                                value="{{ old('clock_in', $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i') : '') }}">
                        </div>
                        <span>～</span>
                        <div class="text-box">
                            <input type="text" name="clock_out"
                                value="{{ old('clock_out', $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i') : '') }}">
                        </div>
                    </div>
                    @if ($errors->has('clock_in'))
                        <div class="error">{{ $errors->first('clock_in') }}</div>
                    @endif
                    @if ($errors->has('clock_out'))
                        <div class="error">{{ $errors->first('clock_out') }}</div>
                    @endif
                </div>
            </div>

            {{-- 休憩1 --}}
            <div class="attendance-row">
                <div class="row-content">
                    <div class="label">休憩1</div>
                    <div class="value">
                        <div class="text-box">
                            <input type="text" name="break_start"
                                value="{{ old('break_start', (isset($attendance->breakTimes[0]) && $attendance->breakTimes[0]->start) ? \Carbon\Carbon::parse($attendance->breakTimes[0]->start)->format('H:i') : '') }}">
                        </div>
                        <span>～</span>
                        <div class="text-box">
                            <input type="text" name="break_end"
                                value="{{ old('break_end', (isset($attendance->breakTimes[0]) && $attendance->breakTimes[0]->end) ? \Carbon\Carbon::parse($attendance->breakTimes[0]->end)->format('H:i') : '') }}">
                        </div>
                    </div>
                    @if ($errors->has('break_start'))
                        <div class="error">{{ $errors->first('break_start') }}</div>
                    @endif
                    @if ($errors->has('break_end'))
                        <div class="error">{{ $errors->first('break_end') }}</div>
                    @endif
                </div>
            </div>

            {{-- 休憩2 --}}
            <div class="attendance-row">
                <div class="row-content">
                    <div class="label">休憩2</div>
                    <div class="value">
                        <div class="text-box">
                            <input type="text" name="break2_start"
                                value="{{ old('break2_start', (isset($attendance->breakTimes[1]) && $attendance->breakTimes[1]->start) ? \Carbon\Carbon::parse($attendance->breakTimes[1]->start)->format('H:i') : '') }}">
                        </div>
                        <span>～</span>
                        <div class="text-box">
                            <input type="text" name="break2_end"
                                value="{{ old('break2_end', (isset($attendance->breakTimes[1]) && $attendance->breakTimes[1]->end) ? \Carbon\Carbon::parse($attendance->breakTimes[1]->end)->format('H:i') : '') }}">
                        </div>
                    </div>
                    @if ($errors->has('break2_start'))
                        <div class="error">{{ $errors->first('break2_start') }}</div>
                    @endif
                    @if ($errors->has('break2_end'))
                        <div class="error">{{ $errors->first('break2_end') }}</div>
                    @endif
                </div>
            </div>

            {{-- 備考 --}}
            <div class="attendance-row note-row">
                <div class="row-content">
                    <div class="label">備考</div>
                    <div class="value">
                        <div class="text-box note">
                            <textarea name="note">{{ old('note', $attendance->note ?? '') }}</textarea>
                        </div>
                    </div>
                    @if ($errors->has('note'))
                        <div class="error">{{ $errors->first('note') }}</div>
                    @endif
                </div>
            </div>

        </div>

        <div class="submit-button">
            <button type="submit" class="btn-modify">修正</button>
        </div>

    </form>
</div>
@endsection