@extends('layouts.user')

@section('title', '勤怠管理画面（休憩中）')

@push('styles')

@endpush

@section('content')
<div class="attendance-wrapper">
    <div class="status-label">休憩中</div>

    <p class="date">
        @php
            $date = \Carbon\Carbon::now();
            $weekdays = ['日','月','火','水','木','金','土'];
            $weekday = $weekdays[$date->dayOfWeek];
        @endphp
        {{ $date->format('Y年n月j日') }}（{{ $weekday }}）
    </p>

    <h1 class="time" id="current-time">{{ $date->format('H:i') }}</h1>

    <form action="{{ route('attendance.break_end') }}" method="POST">
        @csrf
        <button type="submit" class="btn-attendance">休憩戻</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    setInterval(() => {
        const now = new Date();
        const formatted = now.toLocaleTimeString('ja-JP', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
        document.getElementById('current-time').textContent = formatted;
    }, 1000);
</script>
@endpush