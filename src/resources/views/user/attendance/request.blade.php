@extends('layouts.user')

@section('title', '申請一覧')

@section('content')
<div class="request-wrapper">

    <h2 class="section-title">申請一覧</h2>

    <div class="request-tab-row">
        <div class="request-tab-header">
            <div class="request-tab-label active" data-tab="pending">承認待ち</div>
            <div class="request-tab-label" data-tab="approved">承認済み</div>
        </div>
    </div>

    <table class="request-table">
        <thead>
            <tr>
                <th>状態</th>
                <th>名前</th>
                <th>対象日時</th>
                <th>申請理由</th>
                <th>申請日時</th>
                <th>詳細</th>
            </tr>
        </thead>

        <tbody id="tab-content-pending" class="tab-content active">
            @forelse ($pendingRequests as $request)
            <tr>
                <td>承認待ち</td>
                <td>{{ $request->user->name }}</td>
                <td>{{ optional($request->attendance)->work_date ? \Carbon\Carbon::parse($request->attendance->work_date)->format('Y/m/d') : '-' }}</td>
                <td>{{ $request->reason }}</td>
                <td>{{ $request->created_at ? $request->created_at->format('Y/m/d') : '-' }}</td>
                <td>
                    <a href="{{ route('attendance.detail', ['id' => $request->attendance_id]) }}" class="detail-link">詳細</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty-text">承認待ちの申請はありません。</td>
            </tr>
            @endforelse
        </tbody>

        <tbody id="tab-content-approved" class="tab-content">
            @forelse ($approvedRequests as $request)
            <tr>
                <td>承認済み</td>
                <td>{{ $request->user->name }}</td>
                <td>{{ optional($request->attendance)->work_date ? \Carbon\Carbon::parse($request->attendance->work_date)->format('Y/m/d') : '-' }}</td>
                <td>{{ $request->reason }}</td>
                <td>{{ $request->created_at ? $request->created_at->format('Y/m/d') : '-' }}</td>
                <td>
                    <a href="{{ route('attendance.detail', ['id' => $request->attendance_id]) }}" class="detail-link">詳細</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty-text">承認済みの申請はありません。</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.request-tab-label');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabKey = tab.dataset.tab;
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            contents.forEach(c => c.classList.remove('active'));
            document.getElementById('tab-content-' + tabKey).classList.add('active');
        });
    });
});
</script>
@endpush