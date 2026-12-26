@extends('layouts.admin')
@section('title', 'Carrier Database')
@section('page_title', 'Central Carrier Database')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Central Carrier Database</h1>
        <p class="text-muted-ui small mb-0">Inspect centrally stored SAFER carrier records, historical snapshots, and tenant saves.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.scraping-jobs') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-cpu"></i>
            <span>Scraping Jobs</span>
        </a>
        <a href="{{ route('admin.carriers.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.carriers.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Stored Carriers</span>
                    <i class="bi bi-truck"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['total']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Unique SAFER records</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.carriers.index', ['status' => 'active']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Active USDOT</span>
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['active']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Authorized status</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Total Snapshots</span>
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['snapshots']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Immutable historical records</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Company Saves</span>
                <i class="bi bi-bookmark-check"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['saved_links']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Across tenant workspaces</div>
        </div>
    </div>
</div>

{{-- Main Carriers Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.carriers.index') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.carriers.index', ['status' => 'active']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'active' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Active USDOT</a>
                <a href="{{ route('admin.carriers.index', ['status' => 'inactive']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'inactive' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Other / Inactive</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $carriers->count() }} of {{ $carriers->total() }} carriers</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search legal name, DBA, USDOT, MC, or MX...">
                </div>
            </div>
            <div class="col-md-3">
                <input type="text" name="state" class="form-control form-control-sm shadow-none text-uppercase" style="border-color: var(--ui-border);" value="{{ request('state') }}" placeholder="State (e.g. TX)">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'status', 'state']))
                    <a href="{{ route('admin.carriers.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Carrier</th>
                    <th class="py-2 fw-medium">USDOT / MC</th>
                    <th class="py-2 fw-medium">State</th>
                    <th class="py-2 fw-medium">USDOT Status</th>
                    <th class="py-2 fw-medium text-end">Units / Drivers</th>
                    <th class="py-2 fw-medium text-end">Snapshots</th>
                    <th class="py-2 fw-medium text-end">Saves</th>
                    <th class="pe-4 py-2 fw-medium text-end">Last Snapshot</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($carriers as $c)
                    @php
                        $isActive = str_contains(strtoupper((string) $c->usdot_status), 'ACTIVE');
                        $initials = collect(explode(' ', trim((string) ($c->legal_name ?: 'CR'))))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 border fw-semibold flex-shrink-0 text-navy" style="width: 34px; height: 34px; background: var(--ui-muted); border-color: var(--ui-border) !important; font-size: 0.74rem;">
                                    {{ $initials }}
                                </span>
                                <div>
                                    <div class="fw-semibold text-navy">{{ $c->legal_name ?? 'Unavailable' }}</div>
                                    <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $c->dba_name ?: ($c->entity_type ?? 'Carrier') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium text-navy">{{ $c->usdot_number ?? 'Unavailable' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $c->mc_number ?? $c->mx_number ?? 'No MC/MX' }}</div>
                        </td>
                        <td class="text-muted-ui">{{ $c->physical_state ?? '—' }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $isActive ? '#27815C' : '#64748B' }};"></span>
                                {{ $c->usdot_status ?? 'Unavailable' }}
                            </span>
                        </td>
                        <td class="text-end text-navy fw-medium">
                            {{ $c->power_units !== null ? $c->power_units : '—' }} / {{ $c->drivers !== null ? $c->drivers : '—' }}
                        </td>
                        <td class="text-end fw-semibold text-navy">{{ $c->snapshots_count }}</td>
                        <td class="text-end text-muted-ui">{{ $c->company_carriers_count }}</td>
                        <td class="pe-4 text-end text-muted-ui">{{ $c->last_snapshot_at?->diffForHumans() ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted-ui py-5">
                            <i class="bi bi-truck fs-3 d-block mb-2"></i>
                            No carrier records matched your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($carriers->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $carriers->links() }}
        </div>
    @endif
</div>
@endsection
