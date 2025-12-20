<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>COACHTECH 管理 | @yield('title', '管理画面')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=9">
    <link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/staff.css') }}">
    <link rel="stylesheet" href="{{ asset('css/request.css') }}?v=1003">
    <link rel="stylesheet" href="{{ asset('css/monthly.css') }}">
    <link rel="stylesheet" href="{{ asset('css/attendance-detail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/approve.css') }}">

    @stack('styles')
</head>

<body>
    <header class="admin-navbar">
        <div class="admin-navbar-logo">
            <img src="{{ asset('storage/logo/logo.svg') }}" alt="COACHTECH ロゴ">
        </div>

        @auth('admin')
        <nav class="admin-nav">
            <a href="{{ route('admin.attendance.list') }}" class="text-white me-3 text-decoration-none">勤怠一覧</a>
            <a href="{{ route('admin.staff.list') }}" class="text-white me-3 text-decoration-none">スタッフ一覧</a>
            <a href="{{ route('admin.request.list') }}" class="text-white me-3 text-decoration-none">申請一覧</a>

            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-white p-0 m-0 align-baseline text-decoration-none">
                    ログアウト
                </button>
            </form>
        </nav>
        @endauth
    </header>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>