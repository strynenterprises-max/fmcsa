@extends('layouts.admin')
@section('title', 'System Monitoring')
@section('page_title', 'System Monitoring')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">System Health &amp; Monitoring</h1>
        <p class="text-muted-ui small mb-0">Live runtime diagnostics, queue backlog, proxy availability, and recent scraper errors.</p>
    </div>
    <a href="{{ route('admin.proxies.index') }}" class="shadcn-btn-outline text-decoration-none">Proxy Management</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Database &amp; Runtime</div>
            <div class="fs-4 fw-bold text-navy my-2">{{ $metrics['db_connected'] ? 'Healthy' : 'Error' }}</div>
            <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">PHP {{ $metrics['php_version'] }} &middot; {{ $metrics['memory_mb'] }} MB</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Queue Backlog</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($metrics['pending_scraping_jobs']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Driver: {{ $metrics['queue_driver'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Proxy Pool</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $metrics['healthy_proxies'] }} <span class="fs-6 text-muted-ui fw-normal">/ {{ $metrics['active_proxies'] }}</span></div>
            <div class="text-accent" style="font-size: 0.74rem;">Healthy active proxies</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Errors (Last 24h)</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($metrics['failed_jobs_24h']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Maintenance: {{ $metrics['maintenance_mode'] ? 'ON' : 'OFF' }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Proxy Nodes</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr><th class="ps-4 py-2">Name</th><th class="py-2">Status</th><th class="pe-4 py-2 text-end">Success / Fail</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($proxies as $px)
                            <tr>
                                <td class="ps-4 py-2 fw-medium text-navy">{{ $px->name }}</td>
                                <td>{{ ucfirst($px->last_status ?? 'unknown') }}</td>
                                <td class="pe-4 text-end">{{ $px->success_count }} / {{ $px->failure_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-ui py-4">No proxies configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Recent Error Logs</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr><th class="ps-4 py-2">Company</th><th class="py-2">Event</th><th class="pe-4 py-2">Message</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentErrors as $err)
                            <tr>
                                <td class="ps-4 py-2 fw-medium text-navy">{{ $err->company?->name ?? 'System' }}</td>
                                <td class="text-danger">{{ $err->event }}</td>
                                <td class="pe-4 text-muted-ui">{{ \Illuminate\Support\Str::limit($err->message, 85) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-ui py-4">No recent errors.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
