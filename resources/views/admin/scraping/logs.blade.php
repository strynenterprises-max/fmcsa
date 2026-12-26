@extends('layouts.admin')
@section('title', 'Scraping Logs')
@section('page_title', 'Scraping Logs')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Time</th><th>Company</th><th>Job</th><th>Level</th><th>Event</th><th>Message</th></tr></thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td class="text-muted">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->company?->name ?? '—' }}</td>
                        <td>#{{ $log->scraping_job_id }}</td>
                        <td><span class="badge bg-{{ $log->level === 'error' ? 'danger' : ($log->level === 'warning' ? 'warning' : 'info') }}">{{ $log->level }}</span></td>
                        <td><code>{{ $log->event }}</code></td>
                        <td>{{ $log->message }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())<div class="card-footer bg-white">{{ $logs->links() }}</div>@endif
</div>
@endsection
