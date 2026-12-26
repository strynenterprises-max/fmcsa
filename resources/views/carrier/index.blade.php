@extends('layouts.app')
@section('title', 'Carrier Database')
@section('page_title', 'Saved Carrier Database')
@section('content')
<div x-data="{ selected: [] }">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('company.carriers.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Search</label>
                    <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Name, USDOT, MC/MX">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">State</label>
                    <input type="text" name="state" class="form-control form-control-sm" value="{{ request('state') }}" placeholder="e.g. TX">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">USDOT Status</label>
                    <input type="text" name="status" class="form-control form-control-sm" value="{{ request('status') }}" placeholder="ACTIVE">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Min Power Units</label>
                    <input type="number" name="min_power_units" class="form-control form-control-sm" value="{{ request('min_power_units') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sort</label>
                    <select name="sort" class="form-select form-select-sm">
                        <option value="retrieved_desc" @selected(request('sort') === 'retrieved_desc')>Latest Retrieved</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Name A-Z</option>
                        <option value="power_desc" @selected(request('sort') === 'power_desc')>Power Units</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Carriers ({{ $carriers->total() }})</span>
            <form method="POST" action="{{ route('company.exports.store') }}" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="scope" :value="selected.length > 0 ? 'selected' : 'all'">
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="carrier_ids[]" :value="id">
                </template>
                <select name="format" class="form-select form-select-sm" style="width: auto;">
                    <option value="xlsx">XLSX</option>
                    <option value="csv">CSV</option>
                </select>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i>
                    <span x-text="selected.length > 0 ? `Export Selected (${selected.length})` : 'Export All'"></span>
                </button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 36px;"></th>
                        <th>Legal Name</th>
                        <th>USDOT</th>
                        <th>MC/MX</th>
                        <th>State</th>
                        <th>Status</th>
                        <th>Units / Drivers</th>
                        <th>Safety Rating</th>
                        <th>Retrieved</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($carriers as $carrier)
                        <tr>
                            <td><input type="checkbox" class="form-check-input" value="{{ $carrier->id }}" x-model="selected"></td>
                            <td>
                                <a href="{{ route('company.carriers.show', $carrier) }}" class="fw-semibold text-decoration-none">{{ $carrier->legal_name ?? 'Unavailable' }}</a>
                                @if ($carrier->dba_name)
                                    <div class="small text-muted">DBA: {{ $carrier->dba_name }}</div>
                                @endif
                            </td>
                            <td>{{ $carrier->usdot_number ?? 'Unavailable' }}</td>
                            <td>{{ $carrier->mc_number ?? $carrier->mx_number ?? 'Unavailable' }}</td>
                            <td>{{ $carrier->physical_state ?? 'N/A' }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $carrier->usdot_status ?? 'Unavailable' }}</span></td>
                            <td>{{ $carrier->power_units ?? 'N/A' }} / {{ $carrier->drivers ?? 'N/A' }}</td>
                            <td>{{ $carrier->safety_rating ?? 'Unavailable' }}</td>
                            <td class="small text-muted">{{ $carrier->last_snapshot_at?->diffForHumans() ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No saved carriers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($carriers->hasPages())
            <div class="card-footer bg-white">{{ $carriers->links() }}</div>
        @endif
    </div>
</div>
@endsection
