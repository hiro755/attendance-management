@extends('layouts.admin')

@section('title', '管理者会員登録')

@section('content')

<div class="form-wrapper">
    <h2>管理者会員登録</h2>
    <form method="POST" action="{{ route('user.register.post') }}">
        @csrf

        <div class="form-group">
            <label for="name">名前</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">パスワード確認</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit">登録する</button>
    </form>

    <div class="link">
        <a href="{{ route('admin.login') }}">ログインはこちら</a>
    </div>
</div>

@endsection