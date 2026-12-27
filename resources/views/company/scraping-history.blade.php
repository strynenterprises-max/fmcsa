@extends('layouts.app')
@section('title', 'Scraping History')
@section('page_title', 'Company Scraping History')
@section('content')
@php
    $initialJobs = $jobs->map(fn ($job) => [
        'id' => $job->id,
        'search_type' => strtoupper($job->search_type),
        'search_query' => $job->search_query,
        'is_refresh' => (bool) $job->is_refresh,
        'carrier_name' => $job->carrier?->legal_name,
        'carrier_url' => $job->carrier ? route('company.carriers.show', $job->carrier) : null,
        'user_name' => $job->user?->name ?? 'System',
        'status' => $job->status,
        'error_code' => $job->error_code,
        'error_message' => $job->error_message,
        'duration_ms' => $job->duration_ms,
        'created_at' => $job->created_at->format('Y-m-d H:i'),
    ])->values();
@endphp

<div x-data="scrapingHistoryState()">
    {{-- Page Title & Action Strip --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h5 fw-bold text-navy mb-1">Company Scraping History</h1>
            <p class="text-muted-ui small mb-0">Monitor single lookups, bulk range scans, refresh operations, and collection results.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('company.carriers.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
                <i class="bi bi-database"></i>
                <span>Carrier Database</span>
            </a>
            <a href="{{ route('company.search') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
                <i class="bi bi-search"></i>
                <span>New Search</span>
            </a>
        </div>
    </div>

    {{-- Live Animated Queue Progress Banner (Shown when Pending/Processing > 0) --}}
    <div x-show="(stats.queued || 0) > 0" x-cloak class="shadcn-card p-3 p-md-4 mb-4" style="border-left: 4px solid var(--ui-accent) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-2">
            <div class="d-flex align-items-center gap-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background: var(--ui-accent-soft); color: var(--ui-accent);">
                    <span class="spinner-border spinner-border-sm" role="status"></span>
                </span>
                <div>
                    <div class="fw-semibold text-navy small">
                        Background Collection Active &middot; <span class="tabular-nums" x-text="stats.queued"></span> queued
                    </div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">
                        Processing automatically in concurrent batches and refreshing live every 3 seconds.
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-semibold text-navy tabular-nums" x-text="progressPct + '%'"></span>
                <button type="button" class="btn shadcn-btn-outline btn-sm py-1 px-2" @click="fetchLatest()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                </button>
            </div>
        </div>
        <div class="progress" style="height: 7px; background: var(--ui-muted);">
            <div class="progress-bar progress-bar-striped progress-bar-animated" style="background-color: var(--ui-accent);" :style="'width: ' + progressPct + '%'"></div>
        </div>
    </div>

    {{-- 4-Card KPI Summary Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('company.scraping-history') }}" class="text-decoration-none text-dark d-block h-100">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Total Lookups</span>
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2" x-text="stats.total"></div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">All workspace jobs</div>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('company.scraping-history', ['status' => 'completed']) }}" class="text-decoration-none text-dark d-block h-100">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Completed</span>
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2" x-text="stats.completed"></div>
                    <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Snapshot retrieved</div>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('company.scraping-history', ['status' => 'queued']) }}" class="text-decoration-none text-dark d-block h-100">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>In Queue</span>
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2" x-text="stats.queued"></div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Pending &amp; processing</div>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('company.scraping-history', ['status' => 'failed']) }}" class="text-decoration-none text-dark d-block h-100">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Failed</span>
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2" x-text="stats.failed"></div>
                    <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Not found or error</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Main Scraping History Table Card --}}
    <div class="shadcn-card overflow-hidden">
        <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                    <a href="{{ route('company.scraping-history') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                    <a href="{{ route('company.scraping-history', ['status' => 'completed']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'completed' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Completed</a>
                    <a href="{{ route('company.scraping-history', ['status' => 'queued']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'queued' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">In Queue</a>
                    <a href="{{ route('company.scraping-history', ['status' => 'failed']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'failed' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Failed</a>
                </div>
                <span class="small text-muted-ui tabular-nums">Showing {{ $jobs->count() }} of {{ $jobs->total() }} jobs</span>
            </div>

            <form method="GET" class="row g-2 align-items-center">
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <div class="col-md-9">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search USDOT, MC number, carrier name, or error code...">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                    @if (request()->hasAny(['q', 'status']))
                        <a href="{{ route('company.scraping-history') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                    <tr>
                        <th class="ps-4 py-2 fw-medium">ID</th>
                        <th class="py-2 fw-medium">Type</th>
                        <th class="py-2 fw-medium">Query</th>
                        <th class="py-2 fw-medium">Carrier / Result</th>
                        <th class="py-2 fw-medium">Requested By</th>
                        <th class="py-2 fw-medium">Status</th>
                        <th class="py-2 fw-medium text-end">Duration</th>
                        <th class="pe-4 py-2 fw-medium text-end">Date</th>
                    </tr>
                </thead>
                <tbody class="tabular-nums">
                    <template x-for="job in jobs" :key="job.id">
                        <tr>
                            <td class="ps-4 py-3 text-muted-ui" x-text="'#' + job.id"></td>
                            <td class="text-uppercase text-muted-ui" x-text="job.search_type"></td>
                            <td class="fw-semibold text-navy">
                                <span x-text="job.search_query"></span>
                                <span x-show="job.is_refresh" class="badge rounded-1 ms-1" style="background: var(--ui-muted); color: var(--ui-text-muted); font-size: 0.65rem;">Refresh</span>
                            </td>
                            <td>
                                <template x-if="job.carrier_url">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <a :href="job.carrier_url" class="text-navy fw-semibold text-decoration-none" x-text="job.carrier_name"></a>
                                        <a :href="job.carrier_url" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none flex-shrink-0" style="font-size: 0.7rem;">View</a>
                                    </div>
                                </template>
                                <template x-if="!job.carrier_url">
                                    <div class="d-flex align-items-center gap-2">
                                        <template x-if="job.error_code">
                                            <span class="badge rounded-1 flex-shrink-0" style="background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; font-size: 0.66rem;" x-text="job.error_code"></span>
                                        </template>
                                        <span class="text-muted-ui text-truncate" style="max-width: 280px;" :title="job.error_message" x-text="job.error_message || (job.status === 'pending' || job.status === 'processing' ? 'Waiting for SAFER...' : '—')"></span>
                                    </div>
                                </template>
                            </td>
                            <td class="text-muted-ui" x-text="job.user_name"></td>
                            <td>
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                    <template x-if="job.status === 'pending' || job.status === 'processing'">
                                        <span class="spinner-border spinner-border-sm text-warning" style="width: 0.65rem; height: 0.65rem; border-width: 0.12em;"></span>
                                    </template>
                                    <template x-if="job.status !== 'pending' && job.status !== 'processing'">
                                        <span class="rounded-circle" style="width: 6px; height: 6px;" :style="'background: ' + (job.status === 'completed' ? '#27815C' : '#DC2626')"></span>
                                    </template>
                                    <span x-text="job.status.charAt(0).toUpperCase() + job.status.slice(1)"></span>
                                </span>
                            </td>
                            <td class="text-end text-muted-ui" x-text="job.duration_ms ? job.duration_ms + ' ms' : '—'"></td>
                            <td class="pe-4 text-end text-muted-ui" x-text="job.created_at"></td>
                        </tr>
                    </template>
                    <tr x-show="jobs.length === 0">
                        <td colspan="8" class="text-center text-muted-ui py-5">
                            <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                            No scraping jobs recorded yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($jobs->hasPages())
            <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
                {{ $jobs->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function scrapingHistoryState() {
    return {
        stats: @json($jobStats),
        jobs: @json($initialJobs),
        hasFilters: {{ request()->hasAny(['q', 'status']) ? 'true' : 'false' }},
        polling: false,
        processingQueue: false,
        pollTimer: null,
        get doneCount() {
            return (this.stats.completed || 0) + (this.stats.failed || 0);
        },
        get progressPct() {
            const total = Math.max(1, this.stats.total || 0);
            return Math.min(100, Math.round((this.doneCount / total) * 100));
        },
        init() {
            if ((this.stats.queued || 0) > 0 && !this.hasFilters) {
                this.startPolling();
                this.triggerQueueRunner();
            }
        },
        startPolling() {
            if (this.pollTimer) return;
            this.pollTimer = setInterval(() => {
                this.fetchLatest();
                if ((this.stats.queued || 0) > 0) {
                    this.triggerQueueRunner();
                }
            }, 3000);
        },
        async triggerQueueRunner() {
            if (this.processingQueue || (this.stats.queued || 0) === 0) return;
            this.processingQueue = true;
            try {
                const res = await fetch('{{ route('company.scraping-history.process') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.stats) this.stats = data.stats;
                    if (data.jobs) this.jobs = data.jobs;
                }
            } catch (e) {
                // ignore transient network error
            } finally {
                this.processingQueue = false;
            }
        },
        async fetchLatest() {
            if (this.polling) return;
            this.polling = true;
            try {
                const res = await fetch('{{ route('company.scraping-history.poll') }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.stats = data.stats;
                    this.jobs = data.jobs;
                    if ((this.stats.queued || 0) === 0 && this.pollTimer) {
                        clearInterval(this.pollTimer);
                        this.pollTimer = null;
                    }
                }
            } catch (e) {
                // ignore transient network error
            } finally {
                this.polling = false;
            }
        }
    };
}
</script>
@endsection
