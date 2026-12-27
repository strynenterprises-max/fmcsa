@extends('layouts.admin')
@section('title', 'Data Refresh Management')
@section('page_title', 'Data Refresh Management')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Data Refresh Management</h1>
        <p class="text-muted-ui small mb-0">Monitor carrier snapshot freshness (30-day staleness threshold) and queue SAFER refreshes.</p>
    </div>
    <a href="{{ route('admin.scraping-jobs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
        <i class="bi bi-cpu"></i><span>Collection Jobs</span>
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Stored Carriers</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($refreshStats['total_carriers']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Central SAFER directory</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Total Snapshots</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($refreshStats['total_snapshots']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Immutable historical records</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.data-refresh', ['filter' => 'stale']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100">
                <div class="text-muted-ui small">Stale (&gt; 30 Days)</div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($refreshStats['stale_carriers']) }}</div>
                <div class="{{ $refreshStats['stale_carriers'] > 0 ? 'text-warning fw-semibold' : 'text-accent' }}" style="font-size: 0.74rem;">Eligible for refresh</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Refreshes Today</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($refreshStats['refresh_jobs_today']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Queued &amp; completed today</div>
        </div>
    </div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.data-refresh') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('filter') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">Oldest First</a>
                <a href="{{ route('admin.data-refresh', ['filter' => 'stale']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('filter') === 'stale' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">Stale Only (&gt;30d)</a>
            </div>
            <form method="GET" class="d-flex gap-2">
                @if (request('filter'))<input type="hidden" name="filter" value="{{ request('filter') }}">@endif
                <input type="text" name="q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search carrier, USDOT, MC...">
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Search</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Carrier</th>
                    <th class="py-2">USDOT / MC</th>
                    <th class="py-2 text-end">Snapshots</th>
                    <th class="py-2">Last Collected</th>
                    <th class="pe-4 py-2 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($carriers as $carrier)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold text-navy">{{ $carrier->legal_name ?? 'Unavailable' }}</td>
                        <td class="text-muted-ui">{{ $carrier->usdot_number ?? 'N/A' }} {{ $carrier->mc_number ? '/ '.$carrier->mc_number : '' }}</td>
                        <td class="text-end">{{ number_format($carrier->snapshots_count) }}</td>
                        <td class="text-muted-ui">{{ $carrier->last_snapshot_at?->diffForHumans() ?? 'Never' }}</td>
                        <td class="pe-4 text-end">
                            <form method="POST" action="{{ route('admin.data-refresh.trigger', $carrier) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="shadcn-btn-outline btn-sm py-0 px-2" style="font-size: 0.72rem;">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Queue Refresh
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-ui py-5">No carriers matched your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($carriers->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $carriers->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
