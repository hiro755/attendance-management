@extends('layouts.user')

@section('title', '会員登録')

@section('content')
<div class="register-container">
    <h1 class="register-title">会員登録</h1>

    <form action="{{ route('user.register.post') }}" method="POST" class="register-form">
        @csrf

        <div class="form-group">
            <label for="name">名前</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password">
            @error('password') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group form-group-last">
            <label for="password_confirmation">パスワード確認</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
            @error('password_confirmation') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="register-btn">登録する</button>

        <div class="register-link">
            <a href="{{ route('user.login') }}">ログインはこちら</a>
        </div>

    </form>
</div>
@endsection