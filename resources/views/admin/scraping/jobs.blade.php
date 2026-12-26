@extends('layouts.admin')
@section('title', 'Scraping Jobs')
@section('page_title', 'Scraping Jobs Monitor')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>ID</th><th>Company</th><th>Type</th><th>Query</th><th>Proxy</th><th>Status</th><th>Error</th><th>Duration</th><th>Date</th></tr></thead>
            <tbody>
                @foreach ($jobs as $job)
                    <tr>
                        <td>#{{ $job->id }}</td>
                        <td>{{ $job->company?->name ?? 'N/A' }}</td>
                        <td class="text-uppercase">{{ $job->search_type }}</td>
                        <td>{{ $job->search_query }}</td>
                        <td>{{ $job->proxy?->name ?? 'Direct' }}</td>
                        <td><span class="badge bg-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($job->status) }}</span></td>
                        <td class="text-danger">{{ $job->error_code }}</td>
                        <td>{{ $job->duration_ms ? $job->duration_ms.' ms' : '—' }}</td>
                        <td class="text-muted">{{ $job->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($jobs->hasPages())<div class="card-footer bg-white">{{ $jobs->links() }}</div>@endif
</div>
@endsection
