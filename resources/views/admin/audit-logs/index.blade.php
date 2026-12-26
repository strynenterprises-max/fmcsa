@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('page_title', 'Security Audit Logs')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Time</th><th>User</th><th>Company</th><th>Action</th><th>IP</th></tr></thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td class="text-muted">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->user?->email ?? 'System' }}</td>
                        <td>{{ $log->company?->name ?? '—' }}</td>
                        <td><code>{{ $log->action }}</code></td>
                        <td class="text-muted">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())<div class="card-footer bg-white">{{ $logs->links() }}</div>@endif
</div>
@endsection
