@extends('layouts.admin')
@section('title', 'Super Admin Overview')
@section('page_title', 'Platform Executive Overview')
@section('content')
@php
    $totalScrapes = max(1, $stats['successful_scrapes'] + $stats['failed_scrapes']);
    $successRate = round(($stats['successful_scrapes'] / $totalScrapes) * 100, 1);
@endphp

{{-- Primary Executive KPIs --}}
<div class="row g-3 mb-3">
    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">REGISTERED COMPANIES</span>
                <i class="fa-solid fa-buildings text-slate"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums mb-1">{{ $stats['total_companies'] }}</div>
            <div class="small text-slate tabular-nums">
                <span class="text-accent fw-semibold">{{ $stats['active_companies'] }} active</span> &middot; {{ $stats['suspended_companies'] }} suspended
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">SUBSCRIPTIONS</span>
                <i class="fa-solid fa-credit-card text-slate"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums mb-1">{{ $stats['active_subscriptions'] + $stats['trial_subscriptions'] }}</div>
            <div class="small text-slate tabular-nums">
                {{ $stats['active_subscriptions'] }} paid &middot; {{ $stats['trial_subscriptions'] }} trial &middot; {{ $stats['expired_subscriptions'] }} expired
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">SCRAPING SUCCESS RATE</span>
                <i class="fa-solid fa-chart-line text-slate"></i>
            </div>
            <div class="fs-3 fw-bold text-accent tabular-nums mb-1">{{ $successRate }}%</div>
            <div class="small text-slate tabular-nums">
                {{ $stats['successful_scrapes'] }} succeeded &middot; {{ $stats['failed_scrapes'] }} failed
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">STORED CARRIERS</span>
                <i class="fa-solid fa-truck text-slate"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums mb-1">{{ $stats['stored_carriers'] }}</div>
            <div class="small text-slate tabular-nums">
                {{ $stats['total_exports'] }} exports generated
            </div>
        </div>
    </div>
</div>

{{-- Secondary System Strip --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['Total Users', $stats['total_users']],
        ['Pending Approval', $stats['pending_companies']],
        ['Total Searches', $stats['total_searches']],
        ['Active Queue', $stats['queued_jobs']],
        ['PHP Memory (MB)', $stats['memory_usage_mb']],
        ['PHP Runtime', $stats['php_version']],
    ] as [$label, $val])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="enterprise-card p-2 px-3">
                <div class="text-slate" style="font-size: 0.7rem;">{{ $label }}</div>
                <div class="fw-bold text-navy tabular-nums">{{ $val }}</div>
            </div>
        </div>
    @endforeach
</div>

{{-- Two-Column Monitoring Panels --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="enterprise-card overflow-hidden">
            <div class="bg-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <span class="fw-bold text-navy small text-uppercase">Recent Companies</span>
                <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">Manage All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--color-surface); color: var(--color-secondary);">
                        <tr><th class="ps-3 fw-medium">Company</th><th class="fw-medium">Plan</th><th class="fw-medium">Status</th><th class="pe-3 text-end fw-medium">Created</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($recentCompanies as $comp)
                            <tr>
                                <td class="ps-3"><a href="{{ route('admin.companies.show', $comp) }}" class="text-navy fw-semibold text-decoration-none">{{ $comp->name }}</a></td>
                                <td class="text-slate">{{ $comp->latestSubscription?->plan?->name ?? 'None' }}</td>
                                <td><span class="badge bg-{{ $comp->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($comp->status) }}</span></td>
                                <td class="pe-3 text-end text-slate">{{ $comp->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="enterprise-card overflow-hidden">
            <div class="bg-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <span class="fw-bold text-navy small text-uppercase">Recent Scraping Jobs</span>
                <a href="{{ route('admin.scraping-jobs') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">All Jobs</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--color-surface); color: var(--color-secondary);">
                        <tr><th class="ps-3 fw-medium">Company</th><th class="fw-medium">Query</th><th class="fw-medium">Status</th><th class="pe-3 text-end fw-medium">Time</th></tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @foreach ($recentJobs as $job)
                            <tr>
                                <td class="ps-3 text-navy fw-medium">{{ $job->company?->name ?? 'N/A' }}</td>
                                <td class="text-slate">{{ strtoupper($job->search_type) }}: {{ $job->search_query }}</td>
                                <td><span class="badge bg-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($job->status) }}</span></td>
                                <td class="pe-3 text-end text-slate">{{ $job->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
