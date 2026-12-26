@extends('layouts.admin')
@section('title', 'Super Admin Overview')
@section('content')
@php
    $totalScrapes = max(1, $stats['successful_scrapes'] + $stats['failed_scrapes']);
    $successRate = round(($stats['successful_scrapes'] / $totalScrapes) * 100, 1);
    $activeTotal = $stats['active_subscriptions'] + $stats['trial_subscriptions'];
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="h5 fw-bold mb-0">Platform Dashboard</h1>
    <div class="d-flex align-items-center gap-2">
        <span class="shadcn-btn-outline d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar3 text-muted-ui"></i>
            <span class="tabular-nums">{{ now()->subDays(13)->format('d M Y') }} - {{ now()->format('d M Y') }}</span>
        </span>
        <a href="{{ route('admin.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export</span>
        </a>
    </div>
</div>

{{-- Row 1: Live Scraping Activity Chart + 2x2 KPI Cards --}}
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between"
             x-data="{
                period: 'daily',
                series: @js($chartSeries),
                hovered: null,
                get activeData() { return this.series[this.period] || []; },
                get maxTotal() {
                    const m = Math.max(...this.activeData.map(d => d.total), 1);
                    return m;
                }
             }">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold">Scraping Activity</div>
                    <div class="text-muted-ui small" x-text="period === 'daily' ? 'Last 14 days' : (period === 'weekly' ? 'Last 8 weeks' : 'Last 6 months')"></div>
                </div>
                <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'daily' ? 'bg-white shadow-sm fw-semibold' : 'text-muted-ui'" @click="period = 'daily'" style="font-size: 0.75rem;">Daily</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'weekly' ? 'bg-white shadow-sm fw-semibold' : 'text-muted-ui'" @click="period = 'weekly'" style="font-size: 0.75rem;">Weekly</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="period === 'monthly' ? 'bg-white shadow-sm fw-semibold' : 'text-muted-ui'" @click="period = 'monthly'" style="font-size: 0.75rem;">Monthly</button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-end mb-3">
                <div class="d-flex gap-4">
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: #09090B;"></span>
                            <span>Successful</span>
                        </div>
                        <div class="fs-5 fw-bold tabular-nums">{{ number_format($stats['successful_scrapes']) }}</div>
                    </div>
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: #D4D4D8;"></span>
                            <span>Total Searches</span>
                        </div>
                        <div class="fs-5 fw-bold text-muted-ui tabular-nums">{{ number_format($stats['total_searches']) }}</div>
                    </div>
                </div>
                <div x-show="hovered" x-cloak class="small px-2 py-1 rounded-2 border bg-light tabular-nums" style="font-size: 0.74rem;">
                    <strong x-text="hovered?.label"></strong>: <span x-text="hovered?.success"></span> ok / <span x-text="hovered?.total"></span> total
                </div>
            </div>

            {{-- Dynamic Stacked Monochrome Bar Chart --}}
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
                        <span>Total Companies</span>
                        <i class="bi bi-buildings"></i>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums my-2">{{ number_format($stats['total_companies']) }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span style="color: var(--ui-accent-green); font-weight: 500;">&#9650; {{ $stats['active_companies'] }} active</span>
                        <a href="{{ route('admin.companies.index') }}" class="text-muted-ui text-decoration-none">View details &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Active Subscriptions</span>
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums my-2">{{ number_format($activeTotal) }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span style="color: var(--ui-accent-green); font-weight: 500;">&#9650; {{ $stats['trial_subscriptions'] }} trialing</span>
                        <a href="{{ route('admin.subscriptions.index') }}" class="text-muted-ui text-decoration-none">View details &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Stored Carriers</span>
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums my-2">{{ number_format($stats['stored_carriers']) }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span style="color: var(--ui-accent-red); font-weight: 500;">{{ $stats['suspended_companies'] }} suspended</span>
                        <a href="{{ route('admin.carriers.index') }}" class="text-muted-ui text-decoration-none">View details &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Success Rate</span>
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums my-2">{{ $successRate }}%</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span style="color: var(--ui-accent-green); font-weight: 500;">&#9650; {{ $stats['total_exports'] }} exports</span>
                        <a href="{{ route('admin.scraping-jobs') }}" class="text-muted-ui text-decoration-none">View details &#8599;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Carrier Lookups Spline + Platform Health & Capacity --}}
<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Carrier Lookups</span>
                    <a href="{{ route('admin.scraping-jobs') }}" class="text-muted-ui text-decoration-none" title="View all jobs"><i class="bi bi-three-dots"></i></a>
                </div>
                <div class="text-muted-ui small mb-2">Platform-wide SAFER requests</div>
                <div class="fs-3 fw-bold tabular-nums">{{ number_format($stats['total_searches']) }}</div>
                <div class="small" style="color: var(--ui-accent-green);">+{{ $stats['successful_scrapes'] }} completed</div>
            </div>

            <div class="mt-3">
                <svg viewBox="0 0 300 90" class="w-100" style="height: 88px; overflow: visible;">
                    <path d="M0,72 C40,70 65,68 100,56 C135,44 165,58 205,40 C245,22 270,30 300,26" fill="none" stroke="#172536" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="215" cy="36" r="4.5" fill="#27815C" stroke="#FFFFFF" stroke-width="2"/>
                </svg>
                <div class="d-flex justify-content-between text-muted-ui mt-1" style="font-size: 0.68rem;">
                    @foreach ($chartSeries['monthly'] as $m)
                        <span>{{ substr($m['label'], 0, 3) }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="fw-semibold">Platform Health &amp; Capacity</div>
                    <div class="text-muted-ui small">Live runtime, user accounts, and queue telemetry</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.index') }}" class="shadcn-btn-outline text-decoration-none">All Users</a>
                    <a href="{{ route('admin.proxies.index') }}" class="shadcn-btn-outline text-decoration-none">Proxies</a>
                </div>
            </div>

            <div class="row g-3 align-items-center">
                <div class="col-md-4 d-grid gap-3">
                    <div>
                        <div class="text-muted-ui small">Registered Users</div>
                        <div class="fs-4 fw-bold tabular-nums">{{ number_format($stats['total_users']) }}</div>
                        <div class="text-muted-ui" style="font-size: 0.72rem;">Across all company workspaces</div>
                    </div>
                    <div>
                        <div class="text-muted-ui small">Pending Approval</div>
                        <div class="fs-4 fw-bold tabular-nums">{{ number_format($stats['pending_companies']) }}</div>
                        <div class="text-muted-ui" style="font-size: 0.72rem;">Awaiting admin review</div>
                    </div>
                    <div>
                        <div class="text-muted-ui small">Runtime Memory</div>
                        <div class="fs-5 fw-bold tabular-nums">{{ $stats['memory_usage_mb'] }} MB</div>
                        <div class="text-muted-ui" style="font-size: 0.72rem;">PHP {{ $stats['php_version'] }}</div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="rounded-3 p-3 p-md-4" style="background: #F4F4F5; border: 1px solid var(--ui-border);">
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="{{ route('admin.scraping-jobs') }}" class="d-block text-decoration-none text-dark bg-white rounded-2 p-3 border" style="border-color: var(--ui-border) !important;">
                                    <div class="text-muted-ui small">Active Queue</div>
                                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['queued_jobs'] }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">Pending &amp; processing</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.scraping-logs') }}" class="d-block text-decoration-none text-dark bg-white rounded-2 p-3 border" style="border-color: var(--ui-border) !important;">
                                    <div class="text-muted-ui small">Failed Scrapes</div>
                                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['failed_scrapes'] }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">Logged with error codes</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.subscriptions.index') }}" class="d-block text-decoration-none text-dark bg-white rounded-2 p-3 border" style="border-color: var(--ui-border) !important;">
                                    <div class="text-muted-ui small">Expired / Cancelled</div>
                                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['expired_subscriptions'] }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">Inactive subscriptions</div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.export') }}" class="d-block text-decoration-none text-dark bg-white rounded-2 p-3 border" style="border-color: var(--ui-border) !important;">
                                    <div class="text-muted-ui small">Completed Exports</div>
                                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['total_exports'] }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">Download admin CSV</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Recent Companies + Track Scraping Jobs --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-semibold">Recent Companies</div>
                    <div class="text-muted-ui small">Registered tenants at a glance</div>
                </div>
                <a href="{{ route('admin.companies.index') }}" class="shadcn-btn-outline text-decoration-none py-1 px-2"><i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="d-grid gap-3">
                @forelse ($recentCompanies->take(5) as $comp)
                    <a href="{{ route('admin.companies.show', $comp) }}" class="d-flex align-items-center justify-content-between text-decoration-none text-dark p-1 rounded-2" style="transition: background 0.12s;">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 border fw-semibold flex-shrink-0" style="width: 34px; height: 34px; background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.75rem;">
                                {{ strtoupper(substr($comp->name, 0, 2)) }}
                            </span>
                            <div class="text-truncate">
                                <span class="fw-medium small d-block text-truncate">{{ $comp->name }}</span>
                                <span class="text-muted-ui" style="font-size: 0.72rem;">{{ $comp->latestSubscription?->plan?->name ?? 'No Plan' }}</span>
                            </div>
                        </div>
                        <span class="small text-muted-ui flex-shrink-0">{{ ucfirst($comp->status) }}</span>
                    </a>
                @empty
                    <div class="text-muted-ui small py-3 text-center">No companies registered yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100" x-data="{ jobFilter: '', statusTab: 'all' }">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold">Track Scraping Jobs</div>
                    <div class="text-muted-ui small">Monitor SAFER lookups and collection status</div>
                </div>
                <a href="{{ route('admin.export') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-1">
                    <i class="bi bi-download"></i><span>Export CSV</span>
                </a>
            </div>

            {{-- 4 Clickable Status Counters --}}
            <div class="row g-3 mb-3">
                @php
                    $completedPct = $stats['total_searches'] > 0 ? min(100, round(($stats['successful_scrapes'] / $stats['total_searches']) * 100)) : 0;
                    $queuedPct = $stats['total_searches'] > 0 ? min(100, round(($stats['queued_jobs'] / $stats['total_searches']) * 100)) : 0;
                    $failedPct = $stats['total_searches'] > 0 ? min(100, round(($stats['failed_scrapes'] / $stats['total_searches']) * 100)) : 0;
                @endphp
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'completed' ? 'all' : 'completed'">
                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['successful_scrapes'] }}</div>
                    <div class="small text-muted-ui mb-1">Completed <span style="color: var(--ui-accent-green);">{{ $completedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-accent); width: {{ $completedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'pending' ? 'all' : 'pending'">
                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['queued_jobs'] }}</div>
                    <div class="small text-muted-ui mb-1">In Queue <span>{{ $queuedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-primary); width: {{ $queuedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = statusTab === 'failed' ? 'all' : 'failed'">
                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['failed_scrapes'] }}</div>
                    <div class="small text-muted-ui mb-1">Failed <span style="color: var(--ui-accent-red);">{{ $failedPct }}%</span></div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar bg-danger" style="width: {{ $failedPct }}%"></div></div>
                </div>
                <div class="col-6 col-md-3" style="cursor: pointer;" @click="statusTab = 'all'">
                    <div class="fs-5 fw-bold tabular-nums">{{ $stats['total_searches'] }}</div>
                    <div class="small text-muted-ui mb-1">All Jobs</div>
                    <div class="progress" style="height: 4px; background: var(--ui-muted);"><div class="progress-bar" style="background: var(--ui-primary); width: 100%"></div></div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <input type="text" class="form-control form-control-sm" style="max-width: 240px; border-color: var(--ui-border);" placeholder="Filter jobs..." x-model="jobFilter">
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
                            <th class="fw-medium border-bottom">ID</th>
                            <th class="fw-medium border-bottom">Company</th>
                            <th class="fw-medium border-bottom">Type</th>
                            <th class="fw-medium border-bottom">Query</th>
                            <th class="fw-medium border-bottom">Status</th>
                            <th class="fw-medium border-bottom text-end">Time</th>
                        </tr>
                    </thead>
                    <tbody class="tabular-nums">
                        @forelse ($recentJobs->take(8) as $job)
                            <tr x-show="(statusTab === 'all' || statusTab === '{{ $job->status }}') && (jobFilter === '' || '{{ strtolower(($job->company?->name ?? '') . ' ' . $job->search_query . ' ' . $job->status) }}'.includes(jobFilter.toLowerCase()))">
                                <td class="text-muted-ui">#{{ $job->id }}</td>
                                <td class="fw-medium">
                                    @if ($job->company)
                                        <a href="{{ route('admin.companies.show', $job->company) }}" class="text-dark text-decoration-none">{{ $job->company->name }}</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="text-uppercase text-muted-ui">{{ $job->search_type }}</td>
                                <td class="fw-medium">{{ $job->search_query }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $job->status === 'completed' ? '#16A34A' : ($job->status === 'failed' ? '#DC2626' : '#F59E0B') }};"></span>
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="text-end text-muted-ui">{{ $job->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted-ui py-4">No scraping jobs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
