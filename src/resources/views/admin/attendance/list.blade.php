@extends('layouts.admin')

@section('title', '日別勤怠一覧')

@section('content')

<div class="attendance-wrapper">
    <h2 class="attendance-date">{{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}の勤怠</h2>

    <div class="attendance-date-card">
        <form method="GET" class="attendance-date-form" id="dateForm">
            <input type="hidden" name="date" id="dateInput" value="{{ $date }}">

            <button type="button" onclick="changeDate(-1)" class="date-nav-link prev">← 前日</button>

            <div class="date-center" onclick="document.getElementById('custom-date').showPicker()">
                <i class="far fa-calendar calendar-icon"></i>
                <input id="custom-date" type="date" value="{{ $date }}" onchange="submitDate(this.value)">
            </div>

            <button type="button" onclick="changeDate(1)" class="date-nav-link next">翌日 →</button>
        </form>
    </div>

    <div class="attendance-table-card">
        <table class="table attendance-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attendances as $user)
                    @php
                        // 勤怠（この日のレコード）
                        $attendance = $user->attendances->first();

                        $start = $attendance?->clock_in;
                        $end = $attendance?->clock_out;
                        $break = $attendance?->break_time_minutes ?? 0;

                        $totalMinutes = ($start && $end)
                            ? \Carbon\Carbon::parse($end)->diffInMinutes($start) - $break
                            : null;
                    @endphp

                    <tr>
                        <td>{{ $user->name }}</td>

                        <td>{{ $start ? \Carbon\Carbon::parse($start)->format('H:i') : '-' }}</td>
                        <td>{{ $end ? \Carbon\Carbon::parse($end)->format('H:i') : '-' }}</td>

                        <td>{{ sprintf('%d:%02d', floor($break / 60), $break % 60) }}</td>

                        <td>
                            @if ($totalMinutes !== null)
                                {{ sprintf('%d:%02d', floor($totalMinutes / 60), $totalMinutes % 60) }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if ($attendance)
                                <a href="{{ route('admin.attendance.show', $attendance->id) }}" class="attendance-detail-text">詳細</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function changeDate(offset) {
    const currentDate = new Date(document.getElementById('dateInput').value);
    currentDate.setDate(currentDate.getDate() + offset);
    const newDate = currentDate.toISOString().split('T')[0];
    document.getElementById('dateInput').value = newDate;
    document.getElementById('dateForm').submit();
}
function submitDate(value) {
    document.getElementById('dateInput').value = value;
    document.getElementById('dateForm').submit();
}
</script>

@endsection