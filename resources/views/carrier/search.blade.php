@extends('layouts.app')
@section('title', 'Search Carrier')
@section('page_title', 'Search FMCSA SAFER Carrier')
@section('content')
<div class="row g-4" x-data="{ searchType: '{{ old('search_type', 'usdot') }}', loading: false }">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1">Carrier Lookup</h5>
                <p class="text-muted small mb-4">Retrieve live Company Snapshot data directly from FMCSA SAFER.</p>

                <form method="POST" action="{{ route('company.search.submit') }}" @submit="loading = true">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Search Method</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="search_type" id="type_usdot" value="usdot" x-model="searchType">
                            <label class="btn btn-outline-primary" for="type_usdot">USDOT Number</label>
                            <input type="radio" class="btn-check" name="search_type" id="type_mc_mx" value="mc_mx" x-model="searchType">
                            <label class="btn btn-outline-primary" for="type_mc_mx">MC / MX Number</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" x-text="searchType === 'usdot' ? 'USDOT Number (e.g. 2519560)' : 'MC/MX Number (e.g. MC-874542)'"></label>
                        <input type="text" name="search_query" class="form-control form-control-lg" value="{{ old('search_query') }}"
                               :placeholder="searchType === 'usdot' ? '2519560' : 'MC-874542'" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="async" value="1" id="asyncCheck">
                        <label class="form-check-label small" for="asyncCheck">Run in background queue (recommended for slow connections)</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100" :disabled="loading">
                        <span x-show="!loading"><i class="bi bi-search me-2"></i>Retrieve Carrier Snapshot</span>
                        <span x-show="loading" x-cloak><span class="spinner-border spinner-border-sm me-2"></span>Querying FMCSA SAFER...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Monthly Quota Status</h6>
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Searches Used</span>
                    <span>{{ $usage->searches_count }} / {{ $company->effectiveMonthlySearchLimit() }}</span>
                </div>
                @php
                    $limit = max(1, $company->effectiveMonthlySearchLimit());
                    $pct = min(100, round(($usage->searches_count / $limit) * 100));
                @endphp
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $pct }}%"></div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Recent Searches</div>
            <div class="list-group list-group-flush">
                @forelse ($recentJobs as $job)
                    <div class="list-group-item d-flex justify-content-between align-items-center small">
                        <div>
                            <span class="badge bg-light text-dark text-uppercase me-1">{{ $job->search_type }}</span>
                            @if ($job->carrier)
                                <a href="{{ route('company.carriers.show', $job->carrier) }}" class="fw-semibold text-decoration-none">{{ $job->search_query }}</a>
                            @else
                                <span>{{ $job->search_query }}</span>
                            @endif
                        </div>
                        <span class="badge bg-{{ $job->status === 'completed' ? 'success' : ($job->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($job->status) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted small">No recent searches.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
