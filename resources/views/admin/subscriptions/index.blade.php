@extends('layouts.admin')
@section('title', 'Subscriptions')
@section('page_title', 'Subscriptions & Invoices')
@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Active &amp; Recent Subscriptions</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Company</th><th>Plan</th><th>Cycle</th><th>Status</th><th>Ends / Trial Ends</th></tr></thead>
            <tbody>
                @foreach ($subscriptions as $sub)
                    <tr>
                        <td class="fw-semibold"><a href="{{ route('admin.companies.show', $sub->company) }}" class="text-decoration-none">{{ $sub->company?->name }}</a></td>
                        <td>{{ $sub->plan?->name }}</td>
                        <td>{{ ucfirst($sub->billing_cycle) }}</td>
                        <td><span class="badge bg-{{ $sub->status === 'active' ? 'success' : ($sub->status === 'trialing' ? 'info' : 'secondary') }}">{{ ucfirst($sub->status) }}</span></td>
                        <td class="text-muted">{{ ($sub->trial_ends_at ?? $sub->ends_at)?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($subscriptions->hasPages())<div class="card-footer bg-white">{{ $subscriptions->links() }}</div>@endif
</div>
@endsection
