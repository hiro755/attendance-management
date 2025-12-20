@extends('layouts.admin')

@section('title', '修正申請一覧')

@section('content')
<div class="request-wrapper">
    <h2 class="section-title">申請一覧</h2>

    <div class="request-tab-header">
        <div class="request-tab-label active" data-tab="pending">承認待ち</div>
        <div class="request-tab-label" data-tab="approved">承認済み</div>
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
            @foreach ($pendingRequests as $request)
            <tr>
                <td>承認待ち</td>
                <td>{{ $request->user->name }}</td>

                <td>{{ optional($request->attendance)->work_date ?? '-' }}</td>

                <td>{{ $request->reason }}</td>
                <td>
                    {{ $request->applied_at
                        ? \Carbon\Carbon::parse($request->applied_at)->format('Y/m/d')
                        : '-'
                    }}
                </td>
                <td>
                    <a href="{{ route('admin.request.approve', ['attendance_correct_request_id' => $request->id]) }}"
                    class="detail-link">
                        詳細
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>

        <tbody id="tab-content-approved" class="tab-content">
            @foreach ($approvedRequests as $request)
            <tr>
                <td>承認済み</td>
                <td>{{ $request->user->name }}</td>

                <td>{{ optional($request->attendance)->work_date ?? '-' }}</td>

                <td>{{ $request->reason }}</td>
                <td>
                    {{ $request->applied_at
                        ? \Carbon\Carbon::parse($request->applied_at)->format('Y/m/d')
                        : '-'
                    }}
                </td>
                <td>
                    <a href="{{ route('admin.request.approve', ['attendance_correct_request_id' => $request->id]) }}"
                    class="detail-link">
                        詳細
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('styles')

@endpush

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

                contents.forEach(content => content.classList.remove('active'));
                const target = document.getElementById('tab-content-' + tabKey);
                if (target) target.classList.add('active');
            });
        });
    });
</script>
@endpush