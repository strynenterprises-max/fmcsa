@extends('layouts.app')
@section('title', 'Company Dashboard')
@section('page_title', 'Workspace Overview')
@section('content')
@php
    $searchLimit = max(1, $company->effectiveMonthlySearchLimit());
    $searchRemaining = max(0, $searchLimit - $usage->searches_count);
    $savedLimit = max(1, $company->effectiveMaxSavedCarriers());
    $totalScrapes = max(1, $jobStats['completed'] + $jobStats['failed']);
    $successRate = round(($jobStats['completed'] / $totalScrapes) * 100, 1);
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Workspace Overview</h1>
        <p class="text-muted-ui small mb-0">{{ $company->name }} &middot; Monthly Postpaid (${{ $billingSummary['rate_per_collection'] }}/collection)</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.exports.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-excel"></i>
            <span>Exports</span>
        </a>
        <a href="{{ route('company.search') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-search"></i>
            <span>Search Carrier</span>
        </a>
    </div>
</div>

{{-- Row 1: Search Activity Chart + 2x2 KPI Cards --}}
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between"
             x-data="{
                period: 'daily',
                series: @js($chartSeries),
                hovered: null,
                get activeData() { return this.series[this.period] || []; },
                get maxTotal() {
                    return Math.max(...this.activeData.map(d => d.total), 1);
                }
             }">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold text-navy">Search &amp; Collection Activity</div>
                    <div class="text-muted-ui small" x-text="period === 'daily' ? 'Last 14 days' : (period === 'weekly' ? 'Last 8 weeks' : 'Last 6 months')"></div>
                </div>
                <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'daily' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="period = 'daily'" style="font-size: 0.75rem;">Daily</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'weekly' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="period = 'weekly'" style="font-size: 0.75rem;">Weekly</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'monthly' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="period = 'monthly'" style="font-size: 0.75rem;">Monthly</button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-end mb-3">
                <div class="d-flex gap-4">
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: var(--ui-primary);"></span>
                            <span>Successful</span>
                        </div>
                        <div class="fs-5 fw-bold text-navy tabular-nums">{{ number_format($jobStats['completed']) }}</div>
                    </div>
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: var(--ui-accent);"></span>
                            <span>Total Lookups</span>
                        </div>
                        <div class="fs-5 fw-bold text-muted-ui tabular-nums">{{ number_format($jobStats['total']) }}</div>
                    </div>
                </div>
                <div x-show="hovered" x-cloak class="small px-2 py-1 rounded-2 border bg-light tabular-nums" style="font-size: 0.74rem;">
                    <strong x-text="hovered?.label"></strong>: <span x-text="hovered?.success"></span> ok / <span x-text="hovered?.total"></span> total
                </div>
            </div>

            <div>
                <div class="d-flex align-items-end justify-content-between gap-2" style="height: 112px;">
                    <template x-for="(item, idx) in activeData" :key="idx">
                        <div class="d-flex flex-column align-items-center flex-grow-1"
                             style="height: 100%; justify-content: flex-end; cursor: pointer;"
                             @mouseenter="hovered = item"
                             @mouseleave="hovered = null">
                            <div :style="'width: 10px; background: #CBD5E1; border-radius: 3px 3px 0 0; height: ' + Math.max(4, Math.round(((item.total - item.success) / maxTotal) * 96)) + 'px'"></div>
                            <div :style="'width: 10px; background: #172536; border-radius: 0 0 2px 2px; height: ' + Math.max(4, Math.round((item.success / maxTotal) * 96)) + 'px'"></div>
                        </div>
                    </template>
                </div>
                <div class="d-flex justify-content-between text-muted-ui mt-2 tabular-nums" style="font-size: 0.68rem;">
                    <span x-text="activeData[0]?.label ?? ''"></span>
                    <span x-text="activeData[Math.floor(activeData.length / 2)]?.label ?? ''"></span>
                    <span x-text="activeData[activeData.length - 1]?.label ?? ''"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2x2 KPI Grid --}}
    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Current Month Usage</span>
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $billingSummary['accumulated_charges'] }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-accent fw-medium tabular-nums">{{ number_format($billingSummary['collections_count']) }} collections @ ${{ $billingSummary['rate_per_collection'] }}</span>
                        <a href="{{ route('company.search') }}" class="text-muted-ui text-decoration-none">New search &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Saved Carriers</span>
                        <i class="bi bi-database"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $savedCarriersCount }} <span class="fs-6 text-muted-ui fw-normal">/ {{ $savedLimit }}</span></div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-accent fw-medium">&#9650; {{ $listsCount }} lists</span>
                        <a href="{{ route('company.carriers.index') }}" class="text-muted-ui text-decoration-none">View database &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Completed Exports</span>
                        <i class="bi bi-file-earmark-excel"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($exportsCount) }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-muted-ui">XLSX &amp; CSV reports</span>
                        <a href="{{ route('company.exports.index') }}" class="text-muted-ui text-decoration-none">View exports &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Success Rate</span>
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $successRate }}%</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-accent fw-medium">{{ $teamCount }} / {{ $company->effectiveMaxUsers() }} users</span>
                        <a href="{{ route('company.scraping-history') }}" class="text-muted-ui text-decoration-none">View logs &#8599;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Quick SAFER Lookup + Workspace Quota & Plan Card --}}
<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between" x-data="{ type: 'usdot' }">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-semibold text-navy">Quick SAFER Lookup</span>
                    <span class="badge rounded-1" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.7rem;">Live</span>
                </div>
                <p class="text-muted-ui small mb-3">Enter a USDOT or MC/MX number to retrieve a Company Snapshot immediately.</p>
            </div>

            <form method="POST" action="{{ route('company.search.submit') }}" class="d-grid gap-2">
                @csrf
                <div class="btn-group btn-group-sm w-100">
                    <input type="radio" class="btn-check" name="search_type" id="q_usdot" value="usdot" x-model="type">
                    <label class="btn shadcn-btn-outline" :class="type === 'usdot' && 'fw-semibold bg-light'" for="q_usdot">USDOT Number</label>
                    <input type="radio" class="btn-check" name="search_type" id="q_mcmx" value="mc_mx" x-model="type">
                    <label class="btn shadcn-btn-outline" :class="type === 'mc_mx' && 'fw-semibold bg-light'" for="q_mcmx">MC / MX Number</label>
                </div>
                <input type="text" name="search_query" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" :placeholder="type === 'usdot' ? 'e.g. 2519560' : 'e.g. MC-874542'" required>
                <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">
                    <i class="bi bi-search me-1"></i>Retrieve Carrier Snapshot
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="fw-semibold text-navy">Current Month Billing &amp; Usage</div>
                    <div class="text-muted-ui small">{{ $billingSummary['billing_cycle_label'] }} &middot; Next invoice {{ $billingSummary['next_invoice_date'] }}</div>
                </div>
                @if (auth()->user()->isCompanyAdmin($company))
                    <a href="{{ route('company.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Billing &amp; Invoices</a>
                @endif
            </div>

            <div class="rounded-3 p-3" style="background: var(--ui-muted); border: 1px solid var(--ui-border);">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Collections</div>
                            <div class="fs-5 fw-bold text-navy tabular-nums mt-1">{{ number_format($billingSummary['collections_count']) }}</div>
                            <div class="text-accent" style="font-size: 0.72rem;">${{ $billingSummary['rate_per_collection'] }}/each</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Est. Month-End</div>
                            <div class="fs-5 fw-bold text-navy tabular-nums mt-1">${{ $billingSummary['estimated_month_end_invoice'] }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $billingSummary['currency'] }} postpaid</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Outstanding</div>
                            <div class="fs-5 fw-bold text-navy tabular-nums mt-1">${{ $billingSummary['outstanding_balance'] }}</div>
                            <div class="{{ $billingSummary['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }}" style="font-size: 0.72rem;">{{ $billingSummary['payment_status'] }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Spending Cap</div>
                            <div class="fw-bold text-navy tabular-nums mt-1">{{ $billingSummary['spending_limit'] ? '$'.$billingSummary['spending_limit'] : 'Unlimited' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $billingSummary['spending_limit_percent'] !== null ? $billingSummary['spending_limit_percent'].'% used' : 'No hard cap' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Recent Saved Carriers + Track Company Scraping Jobs --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-semibold text-navy">Recent Saved Carriers</div>
                    <div class="text-muted-ui small">Latest carriers in your database</div>
                </div>
                <a href="{{ route('company.carriers.index') }}" class="shadcn-btn-outline text-decoration-none py-1 px-2"><i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="d-grid gap-3">
                @forelse ($recentCarriers as $carrier)
                    @php
                        $initials = collect(explode(' ', trim((string) ($carrier->legal_name ?: 'CR'))))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <a href="{{ route('company.carriers.show', $carrier) }}" class="d-flex align-items-center justify-content-between text-decoration-none text-dark p-1 rounded-2">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 border fw-semibold flex-shrink-0 text-navy" style="width: 34px; height: 34px; background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.74rem;">
                                {{ $initials }}
                            </span>
                            <div class="text-truncate">
                                <span class="fw-medium small d-block text-truncate text-navy">{{ $carrier->legal_name ?? 'Unavailable' }}</span>
                                <span class="text-muted-ui tabular-nums" style="font-size: 0.72rem;">USDOT {{ $carrier->usdot_number ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <span class="small text-muted-ui flex-shrink-0 tabular-nums">{{ $carrier->power_units ?? '—' }} units</span>
                    </a>
                @empty
                    <div class="text-muted-ui small py-4 text-center">No saved carriers yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100" x-data="{ jobFilter: '', statusTab: 'all' }">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold text-navy">Track Scraping Jobs</div>
                    <div class="text-muted-ui small">Your team's SAFER lookups and refresh status</div>
                </div>
                <a href="{{ route('company.scraping-history') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-up-right"></i><span>Full History</span>
                </a>
            </div>

            <div class="row g-3 mb-3">
                @php
                    $completedPct = $jobStats['total'] > 0 ? min(100, round(($jobStats['completed'] / $jobStats['total']) * 100)) : 0;
                    $queuedPct = $jobStats['total'] > 0 ? min(100, round(($jobStats['queued'] / $jobStats['total']) * 100)) : 0;
                    $failedPct = $jobStats['total'] > 0 ? min(100, round(($jobStats['failed'] / $jobStats['total']) * 100)) : 0;
                @endphp
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'completed' ? 'all' : 'completed'">
                    <div class="fs-5 fw-bold text-navy tabular-nums">{{ $jobStats['completed'] }}</div>
                    <div class="small text-muted-ui mb-1">Completed <span class="text-accent">{{ $completedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-accent); width: {{ $completedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'pending' ? 'all' : 'pending'">
                    <div class="fs-5 fw-bold text-navy tabular-nums">{{ $jobStats['queued'] }}</div>
                    <div class="small text-muted-ui mb-1">In Queue <span>{{ $queuedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-primary); width: {{ $queuedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'failed' ? 'all' : 'failed'">
                    <div class="fs-5 fw-bold text-navy tabular-nums">{{ $jobStats['failed'] }}</div>
                    <div class="small text-muted-ui mb-1">Failed <span style="color: var(--ui-accent-red);">{{ $failedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar bg-danger" style="width: {{ $failedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = 'all'">
                    <div class="fs-5 fw-bold text-navy tabular-nums">{{ $jobStats['total'] }}</div>
                    <div class="small text-muted-ui mb-1">All Lookups</div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-primary); width: 100%"></div></div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <input type="text" class="form-control form-control-sm" style="max-width: 240px; border-color: var(--ui-border);" placeholder="Filter lookups..." x-model="jobFilter">
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn shadcn-btn-outline" :class="statusTab === 'all' && 'fw-semibold bg-light'" @click="statusTab = 'all'">All</button>
                    <button type="button" class="btn shadcn-btn-outline" :class="statusTab === 'completed' && 'fw-semibold bg-light'" @click="statusTab = 'completed'">Completed</button>
                    <button type="button" class="btn shadcn-btn-outline" :class="statusTab === 'failed' && 'fw-semibold bg-light'" @click="statusTab = 'failed'">Failed</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="color: var(--ui-text-muted);">
                        <tr>
                            <th class="fw-medium border-bottom">Query</th>
                            <th class="fw-medium border-bottom">Type</th>
                            <th class="fw-medium border-bottom">Carrier</th>
                            <th class="fw-medium border-bottom">Status</th>
                            <th class="fw-medium border-bottom text-end">Time</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($recentJobs->take(8) as $job)
                            <tr x-show="(statusTab === 'all' || statusTab === '{{ $job->status }}') && (jobFilter === '' || '{{ strtolower(($job->carrier?->legal_name ?? '') . ' ' . $job->search_query . ' ' . $job->status) }}'.includes(jobFilter.toLowerCase()))">
                                <td class="fw-semibold text-navy">{{ $job->search_query }}</td>
                                <td class="text-uppercase text-muted-ui">{{ $job->search_type }}</td>
                                <td>
                                    @if ($job->carrier)
                                        <a href="{{ route('company.carriers.show', $job->carrier) }}" class="text-navy text-decoration-none fw-medium">{{ $job->carrier->legal_name }}</a>
                                    @else
                                        <span class="text-muted-ui">{{ $job->error_code ?: '—' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $job->status === 'completed' ? '#27815C' : ($job->status === 'failed' ? '#DC2626' : '#F59E0B') }};"></span>
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="text-end text-muted-ui">{{ $job->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted-ui py-4">No lookups recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
