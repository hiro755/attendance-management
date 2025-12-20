<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>COACHTECH | @yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/user/register2.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/user/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/verify-email.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/attendance-before.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/attendance-after.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/attendance-break.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/checked_out.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/attendance-detail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/request.css') }}">

    @stack('styles')
</head>

<body>

    <header class="user-navbar d-flex justify-content-between align-items-center px-4 py-2" style="background-color: #000;">
        <div class="user-navbar-logo">
            <img src="{{ asset('storage/logo/logo.svg') }}" alt="COACHTECH ロゴ" height="30">
        </div>

        @auth
        <nav class="d-flex align-items-center gap-4">
            <a href="{{ route('attendance.create') }}" class="text-white text-decoration-none">勤怠</a>
            <a href="{{ route('attendance.list') }}" class="text-white text-decoration-none">勤怠一覧</a>
            <a href="{{ route('stamp_request.list') }}" class="text-white text-decoration-none">申請</a>

            <form action="{{ route('user.logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-link text-white text-decoration-none p-0 m-0">ログアウト</button>
            </form>
        </nav>
        @endauth
    </header>

    <main class="user-main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>