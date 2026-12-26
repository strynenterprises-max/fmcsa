@extends('layouts.app')
@section('title', $list->name)
@section('page_title', $list->name)
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span>{{ $list->description ?: 'Custom carrier list' }}</span>
        <a href="{{ route('company.lists.index') }}" class="btn btn-outline-secondary btn-sm">Back to Lists</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Legal Name</th><th>USDOT</th><th>MC/MX</th><th>Status</th><th>Power Units</th></tr></thead>
            <tbody>
                @forelse ($carriers as $carrier)
                    <tr>
                        <td><a href="{{ route('company.carriers.show', $carrier) }}" class="fw-semibold text-decoration-none">{{ $carrier->legal_name ?? 'Unavailable' }}</a></td>
                        <td>{{ $carrier->usdot_number ?? 'N/A' }}</td>
                        <td>{{ $carrier->mc_number ?? $carrier->mx_number ?? 'N/A' }}</td>
                        <td>{{ $carrier->usdot_status ?? 'Unavailable' }}</td>
                        <td>{{ $carrier->power_units ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No carriers in this list yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($carriers->hasPages())<div class="card-footer bg-white">{{ $carriers->links() }}</div>@endif
</div>
@endsection
