@extends('layouts.admin')
@section('title', 'Scraping Jobs')
@section('page_title', 'Scraping Jobs Monitor')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Scraping Jobs Monitor</h1>
        <p class="text-muted-ui small mb-0">Track live SAFER carrier lookups, background queue jobs, proxy routing, and error codes.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.scraping-logs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-journal-text"></i>
            <span>Scraping Logs</span>
        </a>
        <a href="{{ route('admin.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-jobs') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Jobs</span>
                    <i class="bi bi-cpu"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($jobStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">All SAFER requests</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-jobs', ['status' => 'completed']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Completed</span>
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($jobStats['completed']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Snapshot stored</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-jobs', ['status' => 'queued']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Active Queue</span>
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($jobStats['queued']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Pending &amp; processing</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.scraping-jobs', ['status' => 'failed']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Failed Jobs</span>
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($jobStats['failed']) }}</div>
                <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Recorded with error codes</div>
            </div>
        </a>
    </div>
</div>

{{-- Main Scraping Jobs Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.scraping-jobs') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.scraping-jobs', ['status' => 'completed']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'completed' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Completed</a>
                <a href="{{ route('admin.scraping-jobs', ['status' => 'queued']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'queued' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">In Queue</a>
                <a href="{{ route('admin.scraping-jobs', ['status' => 'failed']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'failed' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Failed</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $jobs->count() }} of {{ $jobs->total() }} jobs</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search query, error code, or company...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="search_type" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Search Types</option>
                    <option value="usdot" @selected(request('search_type') === 'usdot')>USDOT</option>
                    <option value="mc_mx" @selected(request('search_type') === 'mc_mx')>MC / MX</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'status', 'search_type']))
                    <a href="{{ route('admin.scraping-jobs') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Job ID</th>
                    <th class="py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Type</th>
                    <th class="py-2 fw-medium">Query</th>
                    <th class="py-2 fw-medium">Proxy</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="py-2 fw-medium">Error</th>
                    <th class="py-2 fw-medium text-end">Duration</th>
                    <th class="pe-4 py-2 fw-medium text-end">Date</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($jobs as $job)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui">#{{ $job->id }}</td>
                        <td class="fw-medium">
                            @if ($job->company)
                                <a href="{{ route('admin.companies.show', $job->company) }}" class="text-navy text-decoration-none">{{ $job->company->name }}</a>
                            @else
                                <span class="text-muted-ui">N/A</span>
                            @endif
                        </td>
                        <td class="text-uppercase text-muted-ui">{{ $job->search_type }}</td>
                        <td class="fw-semibold text-navy">
                            {{ $job->search_query }}
                            @if ($job->is_refresh)
                                <span class="badge rounded-1 ms-1" style="background: var(--ui-muted); color: var(--ui-text-muted); font-size: 0.65rem;">Refresh</span>
                            @endif
                        </td>
                        <td class="text-muted-ui">{{ $job->proxy?->name ?? 'Direct' }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $job->status === 'completed' ? '#27815C' : ($job->status === 'failed' ? '#DC2626' : '#F59E0B') }};"></span>
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($job->error_code)
                                <span class="badge rounded-1" style="background: #FEE2E2; color: #DC2626; font-size: 0.68rem;">{{ $job->error_code }}</span>
                            @else
                                <span class="text-muted-ui">—</span>
                            @endif
                        </td>
                        <td class="text-end text-muted-ui">{{ $job->duration_ms ? $job->duration_ms . ' ms' : '—' }}</td>
                        <td class="pe-4 text-end text-muted-ui">{{ $job->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted-ui py-5">
                            <i class="bi bi-cpu fs-3 d-block mb-2"></i>
                            No scraping jobs matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($jobs->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $jobs->links() }}
        </div>
    @endif
</div>
@endsection
