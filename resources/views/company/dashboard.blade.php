@extends('layouts.app')
@section('title', 'Company Dashboard')
@section('page_title', 'Workspace Overview')
@section('content')
@php
    $searchLimit = max(1, $company->effectiveMonthlySearchLimit());
    $searchPct = min(100, round(($usage->searches_count / $searchLimit) * 100));
    $savedLimit = max(1, $company->effectiveMaxSavedCarriers());
    $savedPct = min(100, round(($savedCarriersCount / $savedLimit) * 100));
@endphp

{{-- Executive KPI Strip --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">MONTHLY SEARCHES</span>
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background: #EEF2F6; color: var(--color-primary);">
                    <i class="fa-solid fa-magnifying-glass fa-xs"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-navy tabular-nums mb-2">
                {{ $usage->searches_count }} <span class="fs-6 text-slate fw-normal">/ {{ $company->effectiveMonthlySearchLimit() }}</span>
            </div>
            <div>
                <div class="progress mb-1" style="height: 5px; background: #EEF2F6;">
                    <div class="progress-bar" style="width: {{ $searchPct }}%; background-color: var(--color-primary);"></div>
                </div>
                <div class="text-slate tabular-nums" style="font-size: 0.72rem;">
                    {{ max(0, $company->effectiveMonthlySearchLimit() - $usage->searches_count) }} credits remaining this cycle
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">SAVED CARRIERS</span>
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background: #E8F5EF; color: var(--color-accent);">
                    <i class="fa-solid fa-database fa-xs"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-navy tabular-nums mb-2">
                {{ $savedCarriersCount }} <span class="fs-6 text-slate fw-normal">/ {{ $company->effectiveMaxSavedCarriers() }}</span>
            </div>
            <div>
                <div class="progress mb-1" style="height: 5px; background: #EEF2F6;">
                    <div class="progress-bar" style="width: {{ $savedPct }}%; background-color: var(--color-accent);"></div>
                </div>
                <div class="text-slate" style="font-size: 0.72rem;">
                    Isolated company carrier database
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">CUSTOM LISTS</span>
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background: #EEF2F6; color: var(--color-primary);">
                    <i class="fa-solid fa-folder-open fa-xs"></i>
                </span>
            </div>
            <div class="fs-4 fw-bold text-navy tabular-nums mb-2">{{ $listsCount }}</div>
            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.72rem;">
                <span class="text-slate">Organized carrier groups</span>
                <a href="{{ route('company.lists.index') }}" class="text-navy fw-semibold text-decoration-none">Manage &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="enterprise-card p-3 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-slate fw-semibold" style="font-size: 0.72rem;">SUBSCRIPTION</span>
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background: #EEF2F6; color: var(--color-primary);">
                    <i class="fa-solid fa-credit-card fa-xs"></i>
                </span>
            </div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="fs-5 fw-bold text-navy">{{ $subscription?->plan?->name ?? 'None' }}</span>
                <span class="badge rounded-1" style="background: #E8F5EF; color: #1B6B49;">{{ ucfirst($subscription?->status ?? 'inactive') }}</span>
            </div>
            <div class="text-slate" style="font-size: 0.72rem;">
                @if ($subscription?->trial_ends_at)
                    Trial ends {{ $subscription->trial_ends_at->format('M d, Y') }}
                @elseif ($subscription?->ends_at)
                    Renews {{ $subscription->ends_at->format('M d, Y') }}
                @else
                    Manage billing &amp; limits
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Quick Carrier Lookup Bar --}}
<div class="enterprise-card p-3 mb-4" x-data="{ type: 'usdot' }">
    <form method="POST" action="{{ route('company.search.submit') }}" class="row g-2 align-items-center">
        @csrf
        <div class="col-lg-3">
            <div class="fw-semibold text-navy small"><i class="fa-solid fa-bolt text-accent me-1"></i>Quick SAFER Lookup</div>
            <div class="text-slate" style="font-size: 0.75rem;">Retrieve live Company Snapshot</div>
        </div>
        <div class="col-sm-4 col-lg-2">
            <select name="search_type" class="form-select form-select-sm" x-model="type">
                <option value="usdot">USDOT Number</option>
                <option value="mc_mx">MC / MX Number</option>
            </select>
        </div>
        <div class="col-sm-5 col-lg-5">
            <input type="text" name="search_query" class="form-control form-control-sm tabular-nums" :placeholder="type === 'usdot' ? 'Enter USDOT (e.g. 2519560)' : 'Enter MC/MX (e.g. MC-874542)'" required>
        </div>
        <div class="col-sm-3 col-lg-2">
            <button type="submit" class="btn btn-navy btn-sm w-100">
                <i class="fa-solid fa-magnifying-glass me-1"></i>Lookup
            </button>
        </div>
    </form>
</div>

{{-- Two-Column Operational Tables --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="enterprise-card h-100 overflow-hidden">
            <div class="bg-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <span class="fw-bold text-navy small text-uppercase">Recent Saved Carriers</span>
                <a href="{{ route('company.carriers.index') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">View Database</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--color-surface); color: var(--color-secondary);">
                        <tr><th class="ps-3 fw-medium">Carrier</th><th class="fw-medium">USDOT</th><th class="fw-medium">Status</th><th class="pe-3 text-end fw-medium">Units</th></tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($recentCarriers as $carrier)
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('company.carriers.show', $carrier) }}" class="text-navy text-decoration-none fw-semibold">{{ $carrier->legal_name ?? 'Unavailable' }}</a>
                                </td>
                                <td class="text-slate">{{ $carrier->usdot_number ?? 'N/A' }}</td>
                                <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $carrier->usdot_status ?? 'Unavailable' }}</span></td>
                                <td class="pe-3 text-end fw-medium">{{ $carrier->power_units ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-slate py-4">No saved carriers yet. Use Quick SAFER Lookup above.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="enterprise-card h-100 overflow-hidden">
            <div class="bg-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--color-border) !important;">
                <span class="fw-bold text-navy small text-uppercase">Recent Scraping Activity</span>
                <a href="{{ route('company.scraping-history') }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">Full History</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background: var(--color-surface); color: var(--color-secondary);">
                        <tr><th class="ps-3 fw-medium">Query</th><th class="fw-medium">Method</th><th class="fw-medium">Status</th><th class="pe-3 text-end fw-medium">Time</th></tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($recentJobs as $job)
                            <tr>
                                <td class="ps-3 fw-medium">
                                    @if ($job->carrier)
                                        <a href="{{ route('company.carriers.show', $job->carrier) }}" class="text-navy text-decoration-none">{{ $job->search_query }}</a>
                                    @else
                                        {{ $job->search_query }}
                                    @endif
                                </td>
                                <td class="text-uppercase text-slate">{{ $job->search_type }}</td>
                                <td>
                                    <span class="badge bg-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}-subtle text-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}-emphasis">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="pe-3 text-end text-slate">{{ $job->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-slate py-4">No scraping activity yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
