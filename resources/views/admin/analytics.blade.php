@extends('layouts.admin')
@section('title', 'Analytics & Reports')
@section('page_title', 'Analytics & Reports')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Platform Analytics &amp; Reports</h1>
        <p class="text-muted-ui small mb-0">Collection throughput, error distribution, carrier geography, and tenant usage rankings.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.export') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-cash-stack"></i><span>Billing CSV</span>
        </a>
        <a href="{{ route('admin.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i><span>Export Operations CSV</span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small"><span>Collection Success Rate</span><i class="bi bi-check-circle"></i></div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $successRate }}%</div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">{{ number_format($completedJobs) }} / {{ number_format($totalJobs) }} jobs</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small"><span>Avg Response Time</span><i class="bi bi-speedometer2"></i></div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($avgDurationMs) }} <span class="fs-6 fw-normal text-muted-ui">ms</span></div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">SAFER snapshot retrieval</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small"><span>Billable Collections</span><i class="bi bi-receipt"></i></div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($billableCollections) }}</div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">${{ $totalUsageUsd }} total usage</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small"><span>Completed Exports</span><i class="bi bi-file-earmark-excel"></i></div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($totalExports) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">XLSX &amp; CSV reports</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Top Tenants by Collection Volume</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr><th class="ps-4 py-2">Company</th><th class="py-2 text-end">Completed Jobs</th><th class="pe-4 py-2 text-end">Total Usage</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($topCompanies as $comp)
                            <tr>
                                <td class="ps-4 py-2 fw-semibold text-navy"><a href="{{ route('admin.companies.show', $comp) }}" class="text-navy text-decoration-none">{{ $comp->name }}</a></td>
                                <td class="text-end">{{ number_format($comp->completed_jobs_count) }}</td>
                                <td class="pe-4 text-end fw-semibold text-accent">${{ number_format((float) ($comp->total_usage_usd ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-ui py-4">No tenant activity yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Top Error Codes</div>
            <div class="p-3 d-flex flex-column gap-2 small tabular-nums">
                @forelse ($topErrors as $err)
                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                        <span class="fw-medium text-navy">{{ $err->error_code }}</span>
                        <span class="badge rounded-pill" style="background: #FEF2F2; color: #DC2626;">{{ number_format($err->count) }}</span>
                    </div>
                @empty
                    <div class="text-muted-ui text-center py-4">No errors recorded.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Top Carrier States</div>
            <div class="p-3 d-flex flex-column gap-2 small tabular-nums">
                @forelse ($stateDistribution as $st)
                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="border-color: var(--ui-border) !important;">
                        <span class="fw-semibold text-navy">{{ $st->physical_state }}</span>
                        <span class="text-muted-ui">{{ number_format($st->count) }} carriers</span>
                    </div>
                @empty
                    <div class="text-muted-ui text-center py-4">No carrier state data yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
