@extends('layouts.app')
@section('title', 'Carrier Database')
@section('page_title', 'Carrier Database')
@section('content')
<div x-data="carrierDatabaseState()">
    {{-- Page Title & Action Strip --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h5 fw-bold text-navy mb-1">Carrier Database</h1>
            <p class="text-muted-ui small mb-0">Browse, filter, organize, and export saved FMCSA SAFER carrier records in your workspace.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('company.lists.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
                <i class="bi bi-folder2-open"></i>
                <span>Saved Lists</span>
            </a>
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

    {{-- 4-Card KPI Summary Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('company.carriers.index') }}" class="text-decoration-none text-dark d-block h-100">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Saved Carriers</span>
                        <i class="bi bi-database"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                        {{ number_format($carrierStats['total']) }}
                        <span class="fs-6 text-muted-ui fw-normal">/ {{ number_format($carrierStats['max_saved']) }}</span>
                    </div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Workspace carrier capacity</div>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('company.carriers.index', ['status' => 'active']) }}" class="text-decoration-none text-dark d-block h-100">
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
                    <span>Total Power Units</span>
                    <i class="bi bi-truck"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['power_units']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Across saved carriers</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Drivers</span>
                    <i class="bi bi-people"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($carrierStats['drivers']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Reported driver count</div>
            </div>
        </div>
    </div>

    {{-- Main Carriers Table Card --}}
    <div class="shadcn-card overflow-hidden">
        <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
            {{-- Top Controls: Segmented Tabs + Export Toolbar --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                        <a href="{{ route('company.carriers.index', request()->except(['status', 'page'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">All</a>
                        <a href="{{ route('company.carriers.index', array_merge(request()->except('page'), ['status' => 'active'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ strtolower((string) request('status')) === 'active' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">Active USDOT</a>
                        <a href="{{ route('company.carriers.index', array_merge(request()->except('page'), ['status' => 'inactive'])) }}"
                           class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ strtolower((string) request('status')) === 'inactive' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                           style="font-size: 0.78rem;">Other / Inactive</a>
                    </div>
                    <span class="small text-muted-ui tabular-nums">Showing {{ $carriers->count() }} of {{ $carriers->total() }} carriers</span>
                </div>

                @if ($company->subscription?->plan?->allow_excel_export ?? true)
                    <form method="POST" action="{{ route('company.exports.store') }}" class="d-flex align-items-center gap-2">
                        @csrf
                        <input type="hidden" name="scope" :value="selected.length > 0 ? 'selected' : 'all'">
                        <template x-for="id in selected" :key="id">
                            <input type="hidden" name="carrier_ids[]" :value="id">
                        </template>
                        <select name="format" class="form-select form-select-sm shadow-none" style="width: auto; border-color: var(--ui-border);">
                            <option value="xlsx">XLSX</option>
                            <option value="csv">CSV</option>
                        </select>
                        <button type="submit" class="btn shadcn-btn-dark btn-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-download"></i>
                            <span x-text="selected.length > 0 ? 'Export Selected (' + selected.length + ')' : 'Export All'"></span>
                        </button>
                    </form>
                @endif
            </div>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('company.carriers.index') }}" class="row g-2 align-items-center">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search legal name, DBA, USDOT, MC, or MX...">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <input type="text" name="state" class="form-control form-control-sm shadow-none text-uppercase" style="border-color: var(--ui-border);" value="{{ request('state') }}" placeholder="State (e.g. TX)">
                </div>
                <div class="col-6 col-md-2">
                    <input type="number" name="min_power_units" min="0" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('min_power_units') }}" placeholder="Min units">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <select name="sort" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                        <option value="retrieved_desc" @selected(request('sort', 'retrieved_desc') === 'retrieved_desc')>Latest Retrieved</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Name A–Z</option>
                        <option value="power_desc" @selected(request('sort') === 'power_desc')>Power Units</option>
                    </select>
                    <button type="submit" class="btn shadcn-btn-dark btn-sm text-nowrap px-3">Filter</button>
                    @if (request()->hasAny(['q', 'state', 'status', 'min_power_units', 'min_drivers', 'rating', 'cargo', 'sort']))
                        <a href="{{ route('company.carriers.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Selection Bar --}}
        <div x-show="selected.length > 0" x-cloak class="px-4 py-2 border-bottom d-flex justify-content-between align-items-center small" style="background: var(--ui-accent-soft); border-color: var(--ui-border) !important;">
            <span class="fw-medium text-navy tabular-nums">
                <span x-text="selected.length"></span> carrier<span x-show="selected.length !== 1">s</span> selected for export
            </span>
            <button type="button" class="btn btn-link btn-sm text-navy p-0 text-decoration-none fw-semibold" @click="clearSelection()">
                Clear selection
            </button>
        </div>

        {{-- Data Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                    <tr>
                        <th class="ps-4 py-2" style="width: 40px;">
                            <input type="checkbox"
                                   class="form-check-input shadow-none"
                                   :checked="isAllSelected"
                                   @change="toggleAll()"
                                   aria-label="Select all carriers on page">
                        </th>
                        <th class="py-2 fw-medium">Carrier</th>
                        <th class="py-2 fw-medium">USDOT / MC</th>
                        <th class="py-2 fw-medium">State</th>
                        <th class="py-2 fw-medium">USDOT Status</th>
                        <th class="py-2 fw-medium text-end">Units / Drivers</th>
                        <th class="py-2 fw-medium">Safety Rating</th>
                        <th class="py-2 fw-medium text-end">Last Snapshot</th>
                        <th class="pe-4 py-2 fw-medium text-end">Profile</th>
                    </tr>
                </thead>
                <tbody class="tabular-nums">
                    @forelse ($carriers as $carrier)
                        @php
                            $statusText = trim((string) ($carrier->usdot_status ?? ''));
                            $isActive = $statusText !== '' && str_starts_with(strtoupper($statusText), 'ACTIVE');
                        @endphp
                        <tr>
                            <td class="ps-4 py-3">
                                <input type="checkbox" class="form-check-input shadow-none" value="{{ $carrier->id }}" x-model="selected">
                            </td>
                            <td class="py-3">
                                <a href="{{ route('company.carriers.show', $carrier) }}" class="fw-semibold text-navy text-decoration-none d-block">
                                    {{ $carrier->legal_name ?? 'Unavailable' }}
                                </a>
                                @if ($carrier->dba_name)
                                    <div class="text-muted-ui" style="font-size: 0.74rem;">DBA: {{ $carrier->dba_name }}</div>
                                @elseif ($carrier->entity_type)
                                    <div class="text-muted-ui" style="font-size: 0.74rem;">{{ \Illuminate\Support\Str::limit($carrier->entity_type, 36) }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium text-navy">{{ $carrier->usdot_number ?? 'Unavailable' }}</div>
                                <div class="text-muted-ui" style="font-size: 0.74rem;">{{ $carrier->mc_number ?? $carrier->mx_number ?? '—' }}</div>
                            </td>
                            <td>
                                @if ($carrier->physical_state)
                                    <span class="px-2 py-1 rounded-1 border fw-medium text-navy" style="font-size: 0.72rem; background: var(--ui-muted); border-color: var(--ui-border) !important;">{{ $carrier->physical_state }}</span>
                                @else
                                    <span class="text-muted-ui">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                    <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $isActive ? '#27815C' : ($statusText ? '#DC2626' : '#94A3B8') }};"></span>
                                    <span>{{ $statusText !== '' ? \Illuminate\Support\Str::limit($statusText, 24) : 'Unavailable' }}</span>
                                </span>
                            </td>
                            <td class="text-end">
                                <span class="fw-medium text-navy">{{ $carrier->power_units !== null ? number_format($carrier->power_units) : '—' }}</span>
                                <span class="text-muted-ui">/</span>
                                <span class="text-muted-ui">{{ $carrier->drivers !== null ? number_format($carrier->drivers) : '—' }}</span>
                            </td>
                            <td>
                                @if ($carrier->safety_rating && strtolower($carrier->safety_rating) !== 'none')
                                    <span class="fw-medium text-navy">{{ $carrier->safety_rating }}</span>
                                @else
                                    <span class="text-muted-ui">Not Rated</span>
                                @endif
                            </td>
                            <td class="text-end text-muted-ui" title="{{ $carrier->last_snapshot_at?->format('Y-m-d H:i:s') }}">
                                {{ $carrier->last_snapshot_at?->diffForHumans() ?? 'N/A' }}
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('company.carriers.show', $carrier) }}" class="shadcn-btn-outline btn-sm py-1 px-2 text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;">
                                    <span>View</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-database fs-3 text-muted-ui d-block mb-2"></i>
                                <div class="fw-semibold text-navy mb-1">No saved carriers found</div>
                                <p class="text-muted-ui small mb-3">
                                    @if (request()->hasAny(['q', 'state', 'status', 'min_power_units', 'min_drivers', 'rating', 'cargo']))
                                        Try adjusting or resetting your active filters.
                                    @else
                                        Search by USDOT or MC/MX number to retrieve and save your first carrier profile.
                                    @endif
                                </p>
                                @if (request()->hasAny(['q', 'state', 'status', 'min_power_units', 'min_drivers', 'rating', 'cargo']))
                                    <a href="{{ route('company.carriers.index') }}" class="shadcn-btn-outline btn-sm text-decoration-none">Reset Filters</a>
                                @else
                                    <a href="{{ route('company.search') }}" class="btn shadcn-btn-dark btn-sm">Search Carrier</a>
                                @endif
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
</div>

<script>
function carrierDatabaseState() {
    return {
        selected: [],
        pageIds: @json($carriers->pluck('id')->map(fn ($id) => (string) $id)->values()),
        get isAllSelected() {
            return this.pageIds.length > 0 && this.pageIds.every(id => this.selected.includes(id));
        },
        toggleAll() {
            if (this.isAllSelected) {
                this.selected = this.selected.filter(id => !this.pageIds.includes(id));
            } else {
                const next = new Set(this.selected);
                this.pageIds.forEach(id => next.add(id));
                this.selected = Array.from(next);
            }
        },
        clearSelection() {
            this.selected = [];
        }
    };
}
</script>
@endsection
