@extends('layouts.admin')
@section('title', 'Scraping Logs')
@section('page_title', 'Scraping Logs')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Scraping Logs</h1>
        <p class="text-muted-ui small mb-0">Inspect real-time SAFER scraper execution events, warnings, and error diagnostics.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.scraping-jobs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-cpu"></i>
            <span>Scraping Jobs</span>
        </a>
        <a href="{{ route('admin.scraping-logs.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-logs') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Events</span>
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($logStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">All recorded log entries</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-logs', ['level' => 'info']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Info Events</span>
                    <i class="bi bi-info-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($logStats['info']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Normal execution</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-logs', ['level' => 'warning']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Warnings</span>
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($logStats['warning']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Retries &amp; notices</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-logs', ['level' => 'error']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Errors</span>
                    <i class="bi bi-x-octagon"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($logStats['error']) }}</div>
                <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Failed requests &amp; parses</div>
            </div>
        </a>
    </div>
</div>

{{-- Main Scraping Logs Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.scraping-logs') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('level') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.scraping-logs', ['level' => 'info']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('level') === 'info' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Info</a>
                <a href="{{ route('admin.scraping-logs', ['level' => 'warning']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('level') === 'warning' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Warning</a>
                <a href="{{ route('admin.scraping-logs', ['level' => 'error']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('level') === 'error' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Error</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $logs->count() }} of {{ $logs->total() }} log entries</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('level'))<input type="hidden" name="level" value="{{ request('level') }}">@endif
            <div class="col-md-9">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search event, message, job ID, or company name...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'level']))
                    <a href="{{ route('admin.scraping-logs') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Timestamp</th>
                    <th class="py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Job</th>
                    <th class="py-2 fw-medium">Level</th>
                    <th class="py-2 fw-medium">Event</th>
                    <th class="pe-4 py-2 fw-medium">Message</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($logs as $log)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui text-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="fw-medium">
                            @if ($log->company)
                                <a href="{{ route('admin.companies.show', $log->company) }}" class="text-navy text-decoration-none">{{ $log->company->name }}</a>
                            @else
                                <span class="text-muted-ui">System</span>
                            @endif
                        </td>
                        <td class="text-muted-ui">#{{ $log->scraping_job_id }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $log->level === 'error' ? '#DC2626' : ($log->level === 'warning' ? '#F59E0B' : '#27815C') }};"></span>
                                {{ ucfirst($log->level) }}
                            </span>
                        </td>
                        <td><code class="text-navy" style="font-size: 0.76rem;">{{ $log->event }}</code></td>
                        <td class="pe-4 text-muted-ui">{{ $log->message }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted-ui py-5">
                            <i class="bi bi-journal-text fs-3 d-block mb-2"></i>
                            No scraping logs matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
