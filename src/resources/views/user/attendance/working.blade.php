@extends('layouts.user')

@section('title', '勤怠管理画面（出勤中）')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/attendance-after.css') }}">
@endpush

@section('content')
<div class="attendance-wrapper">
    <div class="status-label">出勤中</div>

    <p class="date">
        @php
            $date = \Carbon\Carbon::now();
            $weekdays = ['日','月','火','水','木','金','土'];
            $weekday = $weekdays[$date->dayOfWeek];
        @endphp
        {{ $date->format('Y年n月j日') }}（{{ $weekday }}）
    </p>

    <h1 class="time" id="current-time">{{ $date->format('H:i') }}</h1>

    <div class="button-group">
        <form action="{{ route('attendance.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-attendance btn-leave">退勤</button>
        </form>

        <form action="{{ route('attendance.break_in') }}" method="POST">
            @csrf
            <button type="submit" class="btn-attendance btn-break">休憩入</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('current-time').textContent = `${hours}:${minutes}`;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>
@endpush