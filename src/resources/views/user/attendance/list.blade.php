@extends('layouts.user')

@section('title', '勤怠一覧')

@section('content')
<link rel="stylesheet" href="{{ asset('css/user/list.css') }}">

<div class="attendance-wrapper">
    <h2 class="attendance-date">
        {{ \Carbon\Carbon::parse($currentMonth)->locale('ja')->isoFormat('YYYY年MM月') }}の勤怠一覧
    </h2>

    <div class="attendance-date-card">
        <form method="GET" class="attendance-date-form" id="monthForm">
            <input type="hidden" name="month" id="monthInput" value="{{ $currentMonth }}">

            <button type="button" onclick="changeMonth(-1)" class="date-nav-link prev">← 前月</button>

            <div class="date-center" onclick="document.getElementById('custom-month').showPicker()">
                <i class="far fa-calendar calendar-icon"></i>
                <span class="month-text">
                    {{ \Carbon\Carbon::parse($currentMonth)->locale('ja')->isoFormat('YYYY年MM月') }}
                </span>
                <input id="custom-month" type="month" value="{{ $currentMonth }}" onchange="submitMonth(this.value)">
            </div>

            <button type="button" onclick="changeMonth(1)" class="date-nav-link next">翌月 →</button>
        </form>
    </div>

    <div class="attendance-table-card">
        <table class="table attendance-table">
            <thead>
                <tr>
                    <th>日付</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attendances as $attendance)
                    @php
                        $start = $attendance->clock_in;
                        $end = $attendance->clock_out;

                        $break = $attendance->break_time_minutes;
                        $total = $attendance->working_time_minutes;
                    @endphp

                    <tr>
                        <td>{{ \Carbon\Carbon::parse($attendance->work_date)->locale('ja')->isoFormat('YYYY/MM/DD (ddd)') }}</td>

                        <td>{{ $start ? \Carbon\Carbon::parse($start)->format('H:i') : '-' }}</td>
                        <td>{{ $end ? \Carbon\Carbon::parse($end)->format('H:i') : '-' }}</td>

                        <td>
                            {{ $break > 0 ? sprintf('%d:%02d', floor($break / 60), $break % 60) : '0:00' }}
                        </td>

                        <td>
                            {{ $total !== null ? sprintf('%d:%02d', floor($total / 60), $total % 60) : '-' }}
                        </td>

                        <td>
                            <a href="{{ route('attendance.detail', $attendance->id) }}" class="attendance-detail-text">
                                詳細
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function changeMonth(offset) {
        const current = new Date(document.getElementById('monthInput').value + '-01');
        current.setMonth(current.getMonth() + offset);
        const newMonth = current.toISOString().slice(0, 7);
        document.getElementById('monthInput').value = newMonth;
        document.getElementById('monthForm').submit();
    }

    function submitMonth(value) {
        document.getElementById('monthInput').value = value;
        document.getElementById('monthForm').submit();
    }
</script>
@endsection