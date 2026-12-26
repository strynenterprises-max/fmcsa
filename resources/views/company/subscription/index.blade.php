@extends('layouts.app')
@section('title', 'Subscription')
@section('page_title', 'Subscription & Billing')
@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Current Plan: {{ $subscription?->plan?->name ?? 'None' }}</h5>
            <div class="small text-muted">
                Status: <strong>{{ ucfirst($subscription?->status ?? 'inactive') }}</strong>
                @if ($subscription?->ends_at) · Renews/Ends: {{ $subscription->ends_at->format('Y-m-d') }} @endif
                · Monthly Searches Used: {{ $usage->searches_count }} / {{ $company->effectiveMonthlySearchLimit() }}
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach ($plans as $plan)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h6 class="fw-bold">{{ $plan->name }}</h6>
                    <div class="fs-4 fw-bold mb-2">${{ number_format($plan->monthly_price, 0) }}/mo</div>
                    <ul class="small text-muted ps-3 flex-grow-1">
                        @foreach (($plan->features ?? []) as $f)
                            <li>{{ $f }}</li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route('company.subscription.change-plan') }}">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <input type="hidden" name="billing_cycle" value="monthly">
                        <button type="submit" class="btn btn-{{ $subscription?->plan_id === $plan->id ? 'secondary' : 'primary' }} btn-sm w-100" @disabled($subscription?->plan_id === $plan->id)>
                            {{ $subscription?->plan_id === $plan->id ? 'Current Plan' : 'Switch to '.$plan->name }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Invoice History</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light"><tr><th>Invoice #</th><th>Amount</th><th>Status</th><th>Period</th><th>Paid At</th></tr></thead>
            <tbody>
                @forelse ($invoices as $inv)
                    <tr>
                        <td>{{ $inv->invoice_number }}</td>
                        <td>${{ number_format($inv->amount, 2) }}</td>
                        <td><span class="badge bg-success">{{ ucfirst($inv->status) }}</span></td>
                        <td>{{ $inv->billing_period_start?->toDateString() }} - {{ $inv->billing_period_end?->toDateString() }}</td>
                        <td>{{ $inv->paid_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No invoices yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
