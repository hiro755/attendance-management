@extends('layouts.user')

@section('title', '勤怠管理画面（出勤前）')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/attendance/index.css') }}">
@endpush

@section('content')
<div class="attendance-wrapper">
    <div class="status-label">勤務外</div>
    <p class="date">
        @php
            $date = \Carbon\Carbon::now();
            $weekdays = ['日','月','火','水','木','金','土'];
            $weekday = $weekdays[$date->dayOfWeek];
        @endphp
        {{ $date->format('Y年n月j日') }}（{{ $weekday }}）
    </p>
    <h1 class="time">{{ $date->format('H:i') }}</h1>

    <form action="{{ route('attendance.store') }}" method="POST">
        @csrf
        <button type="submit" class="btn-attendance">出勤</button>
    </form>
</div>
@endsection