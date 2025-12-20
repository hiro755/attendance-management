@extends('layouts.user')

@section('title', 'メール認証を完了してください')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user/verify-email.css') }}">
@endpush

@section('content')
<div class="verify-container">
    <p class="verify-message">
        登録していただいたメールアドレスに認証メールを送付しました。<br>
        メール認証を完了してください。
    </p>

    <div class="verify-buttons">
        {{-- Mailhog へ遷移するようリンクを変更 --}}
        <a href="http://localhost:8025" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
            認証はこちらから
        </a>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-secondary">認証メールを再送する</button>
        </form>
    </div>
</div>
@endsection