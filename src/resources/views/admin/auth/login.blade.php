@extends('layouts.admin')

@section('title', 'ログイン')

@section('content')
<div class="login-wrapper">
    <h2 class="login-title">管理者ログイン</h2>

    @php
        $errorsBag = request()->session()->get('errors');
    @endphp

    @if ($errorsBag?->has('login'))
        <div class="alert alert-danger">
            {{ $errorsBag->first('login') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login') }}" class="login-form">
        @csrf

        <div class="mb-3">
            <label class="form-label">メールアドレス</label>
            <input
                type="text"
                name="email"
                class="form-control {{ $errorsBag?->has('email') ? 'is-invalid' : '' }}"
                value="{{ old('email') }}"
                autofocus
            >
            @if ($errorsBag?->has('email'))
                <div class="text-danger small">{{ $errorsBag->first('email') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label">パスワード</label>
            <input
                type="password"
                name="password"
                class="form-control {{ $errorsBag?->has('password') ? 'is-invalid' : '' }}"
            >
            @if ($errorsBag?->has('password'))
                <div class="text-danger small">{{ $errorsBag->first('password') }}</div>
            @endif
        </div>

        <button type="submit" class="btn-submit">管理者ログインする</button>
    </form>
</div>
@endsection