@extends('layouts.app')
@section('title', 'Search Carrier')
@section('page_title', 'Search FMCSA SAFER Carrier')
@section('content')
@php
    $limit = max(1, $company->effectiveMonthlySearchLimit());
    $remaining = max(0, $limit - $usage->searches_count);
    $pct = min(100, round(($usage->searches_count / $limit) * 100));
    $totalAttempted = max(1, $usage->successful_collections + $usage->failed_collections);
    $successRate = round(($usage->successful_collections / $totalAttempted) * 100, 1);
@endphp

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Search FMCSA SAFER Carrier</h1>
        <p class="text-muted-ui small mb-0">Look up any motor carrier by USDOT or MC/MX number and save structured Company Snapshot records.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.carriers.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-database"></i>
            <span>Carrier Database</span>
        </a>
        <a href="{{ route('company.scraping-history') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-clock-history"></i>
            <span>Scraping History</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Monthly Searches</span>
                <i class="bi bi-search"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $usage->searches_count }} <span class="fs-6 text-muted-ui fw-normal">/ {{ $limit }}</span></div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">{{ $remaining }} credits remaining</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Success Rate</span>
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $successRate }}%</div>
            <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">{{ $usage->successful_collections }} succeeded &middot; {{ $usage->failed_collections }} failed</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Saved Carriers</span>
                <i class="bi bi-bookmark-check"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($savedCarriersCount) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">In your company database</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Active Queue</span>
                <i class="bi bi-cpu"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $activeQueueCount }} <span class="fs-6 text-muted-ui fw-normal">/ {{ $company->effectiveMaxConcurrentJobs() }}</span></div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Concurrency allocation</div>
        </div>
    </div>
</div>

{{-- Two-Column Search Workspace --}}
<div class="row g-4" x-data="{
    lookupMode: '{{ old('bulk_mode') || request()->routeIs('company.bulk-search') ? 'bulk' : 'single' }}',
    searchType: '{{ old('search_type', 'usdot') }}',
    queryVal: '{{ old('search_query', '') }}',
    bulkMode: '{{ old('bulk_mode', 'range') }}',
    rangeStart: '{{ old('range_start', '') }}',
    rangeEnd: '{{ old('range_end', '') }}',
    bulkNumbers: @js(old('bulk_numbers', '')),
    loading: false,
    get estimatedCount() {
        if (this.bulkMode === 'range') {
            const s = parseInt((this.rangeStart || '').replace(/\D/g, ''), 10);
            const e = parseInt((this.rangeEnd || '').replace(/\D/g, ''), 10);
            if (!isNaN(s) && !isNaN(e) && e >= s) return (e - s) + 1;
            return 0;
        }
        return (this.bulkNumbers || '').split(/[\r\n,;]+/).map(v => v.trim()).filter(Boolean).length;
    }
}">
    <div class="col-lg-7">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Carrier Lookup</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Retrieve single snapshots or scan a range of up to 1,000 carriers</div>
                </div>
                <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="lookupMode === 'single' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="lookupMode = 'single'" style="font-size: 0.76rem;">Single Lookup</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-3 py-1" :class="lookupMode === 'bulk' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="lookupMode = 'bulk'" style="font-size: 0.76rem;">Bulk Range / List</button>
                </div>
            </div>

            {{-- Single Carrier Lookup Form --}}
            <form method="POST" action="{{ route('company.search.submit') }}" x-show="lookupMode === 'single'" @submit="loading = true">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">SEARCH METHOD</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="search_type" id="type_usdot" value="usdot" x-model="searchType">
                            <label class="btn w-100 py-2 text-start d-flex align-items-center justify-content-between"
                                   :class="searchType === 'usdot' ? 'shadcn-btn-dark' : 'shadcn-btn-outline'"
                                   for="type_usdot">
                                <span><i class="bi bi-hash me-1"></i>USDOT Number</span>
                                <i class="bi bi-check-circle-fill" x-show="searchType === 'usdot'"></i>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="search_type" id="type_mc_mx" value="mc_mx" x-model="searchType">
                            <label class="btn w-100 py-2 text-start d-flex align-items-center justify-content-between"
                                   :class="searchType === 'mc_mx' ? 'shadcn-btn-dark' : 'shadcn-btn-outline'"
                                   for="type_mc_mx">
                                <span><i class="bi bi-card-text me-1"></i>MC / MX Number</span>
                                <i class="bi bi-check-circle-fill" x-show="searchType === 'mc_mx'"></i>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;" x-text="searchType === 'usdot' ? 'USDOT NUMBER*' : 'MC / MX NUMBER*'"></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted-ui" style="border-color: var(--ui-border);">
                            <i class="bi" :class="searchType === 'usdot' ? 'bi-truck' : 'bi-file-text'"></i>
                        </span>
                        <input type="text" name="search_query" x-model="queryVal" class="form-control form-control-lg tabular-nums shadow-none"
                               style="border-color: var(--ui-border); font-size: 1rem;"
                               :placeholder="searchType === 'usdot' ? 'e.g. 2519560' : 'e.g. MC-874542'" :required="lookupMode === 'single'">
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 small">
                        <span class="text-muted-ui" style="font-size: 0.74rem;">Quick example:</span>
                        <button type="button" class="btn btn-link p-0 text-accent text-decoration-none" style="font-size: 0.74rem;"
                                @click="searchType = 'usdot'; queryVal = '2519560'">USDOT 2519560</button>
                        <span class="text-muted-ui">&middot;</span>
                        <button type="button" class="btn btn-link p-0 text-accent text-decoration-none" style="font-size: 0.74rem;"
                                @click="searchType = 'mc_mx'; queryVal = 'MC-874542'">MC-874542</button>
                    </div>
                </div>

                <div class="p-3 rounded-2 mb-4 border" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="async" value="1" id="asyncCheck">
                        <label class="form-check-label text-navy fw-medium small" for="asyncCheck">Run in background queue</label>
                        <div class="text-muted-ui" style="font-size: 0.72rem;">Queues the lookup job so you can keep working while SAFER responds.</div>
                    </div>
                </div>

                <button type="submit" class="btn shadcn-btn-dark w-100 py-2" style="height: 44px;" :disabled="loading">
                    <span x-show="!loading"><i class="bi bi-search me-2"></i>Retrieve Carrier Snapshot</span>
                    <span x-show="loading" x-cloak><span class="spinner-border spinner-border-sm me-2"></span>Querying FMCSA SAFER...</span>
                </button>
            </form>

            {{-- Bulk Range / List Scan Form --}}
            <form method="POST" action="{{ route('company.search.bulk') }}" x-show="lookupMode === 'bulk'" x-cloak @submit="loading = true">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">NUMBER TYPE</label>
                        <select name="search_type" class="form-select form-select-sm" style="border-color: var(--ui-border);" x-model="searchType">
                            <option value="mc_mx">MC / MX Authority Number</option>
                            <option value="usdot">USDOT Number</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">BATCH INPUT MODE</label>
                        <select name="bulk_mode" class="form-select form-select-sm" style="border-color: var(--ui-border);" x-model="bulkMode">
                            <option value="range">Number Range (Start to End)</option>
                            <option value="list">Paste List of Numbers</option>
                        </select>
                    </div>
                </div>

                {{-- Range Inputs --}}
                <div class="row g-3 mb-3" x-show="bulkMode === 'range'">
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">START NUMBER*</label>
                        <input type="text" name="range_start" x-model="rangeStart" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" :placeholder="searchType === 'mc_mx' ? 'e.g. MC-874500' : 'e.g. 2519500'" :required="lookupMode === 'bulk' && bulkMode === 'range'">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">END NUMBER*</label>
                        <input type="text" name="range_end" x-model="rangeEnd" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" :placeholder="searchType === 'mc_mx' ? 'e.g. MC-874600' : 'e.g. 2519600'" :required="lookupMode === 'bulk' && bulkMode === 'range'">
                    </div>
                </div>

                {{-- Paste List Input --}}
                <div class="mb-3" x-show="bulkMode === 'list'" x-cloak>
                    <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">CARRIER NUMBERS (ONE PER LINE OR COMMA SEPARATED)*</label>
                    <textarea name="bulk_numbers" x-model="bulkNumbers" rows="4" class="form-control form-control-sm tabular-nums" style="border-color: var(--ui-border);" placeholder="MC-874542&#10;MC-874543&#10;MC-874544" :required="lookupMode === 'bulk' && bulkMode === 'list'"></textarea>
                </div>

                {{-- Target List & Auto-Save --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">ADD TO EXISTING LIST (OPTIONAL)</label>
                        <select name="carrier_list_id" class="form-select form-select-sm" style="border-color: var(--ui-border);">
                            <option value="">None (Save to Database only)</option>
                            @foreach ($lists as $list)
                                <option value="{{ $list->id }}">{{ $list->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-navy" style="font-size: 0.74rem;">OR CREATE NEW LIST</label>
                        <input type="text" name="new_list_name" class="form-control form-control-sm" style="border-color: var(--ui-border);" placeholder="e.g. MC 874500-874600 Scan">
                    </div>
                </div>

                <div class="p-3 rounded-2 mb-4 border d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="auto_save" value="1" id="autoSaveCheck" checked>
                        <label class="form-check-label text-navy fw-medium small" for="autoSaveCheck">Auto-save found carriers</label>
                    </div>
                    <div class="small tabular-nums">
                        <span class="text-muted-ui">Estimated batch:</span>
                        <strong :class="estimatedCount > 1000 || estimatedCount > {{ $remaining }} ? 'text-danger' : 'text-accent'" x-text="estimatedCount + ' carriers'"></strong>
                    </div>
                </div>

                <button type="submit" class="btn shadcn-btn-dark w-100 py-2" style="height: 44px;" :disabled="loading || estimatedCount === 0 || estimatedCount > 1000">
                    <span x-show="!loading"><i class="bi bi-layers me-2"></i>Queue Bulk Range Scan (<span x-text="estimatedCount"></span>)</span>
                    <span x-show="loading" x-cloak><span class="spinner-border spinner-border-sm me-2"></span>Queuing Batch Jobs...</span>
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
        {{-- Quota Progress Card --}}
        <div class="shadcn-card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold text-navy small">Monthly Quota Usage</span>
                <span class="small fw-semibold text-navy tabular-nums">{{ $pct }}%</span>
            </div>
            <div class="progress mb-2" style="height: 6px; background: var(--ui-muted);">
                <div class="progress-bar" style="width: {{ $pct }}%; background: {{ $pct > 85 ? 'var(--ui-accent-red)' : 'var(--ui-accent)' }};"></div>
            </div>
            <div class="d-flex justify-content-between text-muted-ui tabular-nums" style="font-size: 0.74rem;">
                <span>{{ $usage->searches_count }} searches used</span>
                <span>{{ $limit }} monthly limit</span>
            </div>
        </div>

        {{-- Recent Searches Card --}}
        <div class="shadcn-card overflow-hidden flex-grow-1">
            <div class="px-3 px-md-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <div>
                    <div class="fw-semibold text-navy">Recent Searches</div>
                    <div class="text-muted-ui" style="font-size: 0.74rem;">Latest lookups in this workspace</div>
                </div>
                <a href="{{ route('company.scraping-history') }}" class="shadcn-btn-outline text-decoration-none py-1 px-2" style="font-size: 0.74rem;">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <tbody class="tabular-nums">
                        @forelse ($recentJobs->take(7) as $job)
                            <tr>
                                <td class="ps-3 py-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-1 text-uppercase" style="background: var(--ui-muted); color: var(--ui-text-muted); font-size: 0.65rem;">{{ $job->search_type }}</span>
                                        @if ($job->carrier)
                                            <a href="{{ route('company.carriers.show', $job->carrier) }}" class="fw-semibold text-navy text-decoration-none">{{ $job->search_query }}</a>
                                        @else
                                            <span class="fw-medium text-navy">{{ $job->search_query }}</span>
                                        @endif
                                    </div>
                                    <div class="text-muted-ui text-truncate" style="font-size: 0.7rem; max-width: 200px;">
                                        {{ $job->carrier?->legal_name ?? ($job->error_message ?: 'Processing') }}
                                    </div>
                                </td>
                                <td class="pe-3 text-end">
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.7rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $job->status === 'completed' ? '#27815C' : ($job->status === 'failed' ? '#DC2626' : '#F59E0B') }};"></span>
                                        {{ ucfirst($job->status) }}
                                    </span>
                                    <div class="text-muted-ui mt-1" style="font-size: 0.68rem;">{{ $job->created_at->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-muted-ui py-4">No recent searches yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
