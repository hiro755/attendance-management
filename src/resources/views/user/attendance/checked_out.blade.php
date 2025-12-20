@extends('layouts.user')

@section('title', '勤怠管理画面（退勤済）')

@push('styles')

@endpush

@section('content')
<div class="attendance-wrapper">
    <div class="status-label">退勤済</div>
    <p class="date">
        @php
            $date = \Carbon\Carbon::now();
            $weekdays = ['日','月','火','水','木','金','土'];
            $weekday = $weekdays[$date->dayOfWeek];
        @endphp
        {{ $date->format('Y年n月j日') }}（{{ $weekday }}）
    </p>
    <h1 class="time">{{ $date->format('H:i') }}</h1>

    <p class="message">お疲れ様でした。</p>
</div>
@endsection