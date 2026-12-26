@extends('layouts.admin')
@section('title', 'Carrier Database')
@section('page_title', 'Central Carrier Database')
@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Search legal name, USDOT, MC...">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Legal Name</th><th>USDOT</th><th>MC/MX</th><th>Status</th><th>Units</th><th>Last Snapshot</th></tr></thead>
            <tbody>
                @foreach ($carriers as $c)
                    <tr>
                        <td class="fw-semibold">{{ $c->legal_name ?? 'Unavailable' }}</td>
                        <td>{{ $c->usdot_number ?? 'N/A' }}</td>
                        <td>{{ $c->mc_number ?? $c->mx_number ?? 'N/A' }}</td>
                        <td>{{ $c->usdot_status ?? 'Unavailable' }}</td>
                        <td>{{ $c->power_units ?? 'N/A' }}</td>
                        <td class="text-muted">{{ $c->last_snapshot_at?->diffForHumans() ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($carriers->hasPages())<div class="card-footer bg-white">{{ $carriers->links() }}</div>@endif
</div>
@endsection
