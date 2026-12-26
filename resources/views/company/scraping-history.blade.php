@extends('layouts.app')
@section('title', 'Scraping History')
@section('page_title', 'Company Scraping History')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr><th>ID</th><th>Type</th><th>Query</th><th>Carrier</th><th>User</th><th>Status</th><th>Duration</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse ($jobs as $job)
                    <tr>
                        <td>#{{ $job->id }}</td>
                        <td class="text-uppercase">{{ $job->search_type }}</td>
                        <td>{{ $job->search_query }} @if($job->is_refresh)<span class="badge bg-info-subtle text-info-emphasis">Refresh</span>@endif</td>
                        <td>
                            @if ($job->carrier)
                                <a href="{{ route('company.carriers.show', $job->carrier) }}" class="text-decoration-none">{{ $job->carrier->legal_name }}</a>
                            @else
                                <span class="text-muted">{{ $job->error_message ?: '—' }}</span>
                            @endif
                        </td>
                        <td>{{ $job->user?->name ?? 'System' }}</td>
                        <td><span class="badge bg-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($job->status) }}</span></td>
                        <td>{{ $job->duration_ms ? $job->duration_ms.' ms' : '—' }}</td>
                        <td class="text-muted">{{ $job->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No scraping jobs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jobs->hasPages())<div class="card-footer bg-white">{{ $jobs->links() }}</div>@endif
</div>
@endsection
