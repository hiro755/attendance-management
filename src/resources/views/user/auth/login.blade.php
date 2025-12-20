@extends('layouts.user')

@section('title', 'ログイン')

@section('head')

@endsection

@section('content')
<div class="login-wrapper">
    <h1 class="login-title">ログイン</h1>

    <form method="POST" action="{{ route('user.login') }}" class="login-form">
        @csrf

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">パスワード</label>
            <input id="password" type="password" name="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="login-button">ログインする</button>
        </div>

        <p class="register-link">
            <a href="{{ route('user.register') }}">会員登録はこちら</a>
        </p>
    </form>
</div>
@endsection