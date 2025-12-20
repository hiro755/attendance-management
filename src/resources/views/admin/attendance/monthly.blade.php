@extends('layouts.admin')

@section('title', 'スタッフ勤怠（月次）')

@section('content')
<div class="monthly-attendance-wrapper">
    <div class="monthly-inner">
        <div class="staff-name">{{ $staff->name }} さんの勤怠</div>

        <div class="month-card">
            <div class="month-form">
                <form method="GET" action="{{ route('admin.attendance.staff.monthly', ['id' => $staff->id]) }}">
                    <button class="month-nav-link" type="submit" name="month" value="{{ $prevMonth }}">
                        <span class="arrow">←</span>
                        <span class="nav-text">前月</span>
                    </button>
                </form>

                <form method="GET" action="{{ route('admin.attendance.staff.monthly', ['id' => $staff->id]) }}">
                    <div class="month-center">
                        <i class="fa fa-calendar calendar-icon" onclick="openMonthPicker()"></i>
                        <input
                            type="month"
                            name="month"
                            class="hidden-month-input"
                            value="{{ $currentMonth->format('Y-m') }}"
                            onchange="this.form.submit()"
                        >
                        <span class="month-display" onclick="openMonthPicker()">
                            {{ $currentMonth->format('Y/m') }}
                        </span>
                    </div>
                </form>

                <form method="GET" action="{{ route('admin.attendance.staff.monthly', ['id' => $staff->id]) }}">
                    <button class="month-nav-link" type="submit" name="month" value="{{ $nextMonth }}">
                        <span class="nav-text">翌月</span>
                        <span class="arrow">→</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="monthly-attendance-container">
            <div class="card">
                <table class="attendance-table">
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
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($attendance->work_date)->isoFormat('MM/DD(ddd)') }}</td>
                                <td>{{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i') : '-' }}</td>
                                <td>{{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i') : '-' }}</td>

                                <td>
                                    @if ($attendance->break_duration)
                                        @php
                                            $breakH = floor($attendance->break_duration / 60);
                                            $breakM = $attendance->break_duration % 60;
                                            echo sprintf('%d:%02d', $breakH, $breakM);
                                        @endphp
                                    @else
                                        0:00
                                    @endif
                                </td>

                                <td>
                                    @if ($attendance->clock_in && $attendance->clock_out)
                                        @php
                                            $start = \Carbon\Carbon::parse($attendance->clock_in);
                                            $end = \Carbon\Carbon::parse($attendance->clock_out);
                                            $diff = $end->diffInMinutes($start) - $attendance->break_duration;
                                            $totalH = floor($diff / 60);
                                            $totalM = $diff % 60;
                                            echo sprintf('%d:%02d', $totalH, $totalM);
                                        @endphp
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="detail-cell">
                                    <a href="{{ route('admin.attendance.show', ['id' => $attendance->id]) }}">
                                        詳細
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="csv-button">
                <form action="{{ route('admin.staff.attendance.csv', ['id' => $staff->id]) }}" method="GET">
                    <input type="hidden" name="month" value="{{ $currentMonth->format('Y-m') }}">
                    <button type="submit">CSV出力</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openMonthPicker() {
        const input = document.querySelector('.hidden-month-input');
        input.style.opacity = '1';
        input.style.pointerEvents = 'auto';
        input.style.position = 'absolute';
        input.style.zIndex = '9999';
        input.showPicker();
        setTimeout(() => {
            input.style.opacity = '0';
            input.style.pointerEvents = 'none';
            input.style.position = 'absolute';
        }, 300);
    }
</script>
@endsection