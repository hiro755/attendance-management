@extends('layouts.admin')

@section('title', 'スタッフ一覧')

@section('content')
<h2 class="staff-title">スタッフ一覧</h2>

<div class="staff-list-container">
    <table class="staff-table">
        <thead>
            <tr>
                <th>名前</th>
                <th>メールアドレス</th>
                <th>月次勤怠</th>
            </tr>
        </thead>
        <tbody>
            @forelse($staffs as $staff)
                <tr>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>
                        <a href="{{ route('admin.attendance.staff.monthly', ['id' => $staff->id]) }}" class="detail-link">
                            詳細
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">スタッフが登録されていません。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection