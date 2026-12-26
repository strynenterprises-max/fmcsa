@extends('layouts.admin')
@section('title', 'Subscriptions')
@section('page_title', 'Subscriptions & Invoices')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Subscriptions &amp; Invoices</h1>
        <p class="text-muted-ui small mb-0">Track tenant billing cycles, free trials, subscription renewals, and paid invoices.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.plans.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-layers"></i>
            <span>Manage Plans</span>
        </a>
        <a href="{{ route('admin.subscriptions.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.subscriptions.index', ['status' => 'active']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Active Paid</span>
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($subStats['active']) }}</div>
                <div class="text-accent fw-medium" style="font-size: 0.74rem;">&#9650; Current billing</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.subscriptions.index', ['status' => 'trialing']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Trialing</span>
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($subStats['trialing']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">Active free trials</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.subscriptions.index', ['status' => 'expired']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Expired / Cancelled</span>
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($subStats['expired']) }}</div>
                <div style="color: var(--ui-accent-red); font-size: 0.74rem;" class="fw-medium">Needs renewal</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Recorded Revenue</span>
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ number_format((float) $subStats['revenue'], 2) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Paid invoices total</div>
        </div>
    </div>
</div>

{{-- Main Subscriptions Table Card --}}
<div class="shadcn-card overflow-hidden mb-4">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">All</a>
                <a href="{{ route('admin.subscriptions.index', ['status' => 'active']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'active' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Active</a>
                <a href="{{ route('admin.subscriptions.index', ['status' => 'trialing']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'trialing' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Trialing</a>
                <a href="{{ route('admin.subscriptions.index', ['status' => 'expired']) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status') === 'expired' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.78rem;">Expired</a>
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $subscriptions->count() }} of {{ $subscriptions->total() }} subscriptions</span>
        </div>

        <form method="GET" class="row g-2 align-items-center">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search by company name or email...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="cycle" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Billing Cycles</option>
                    <option value="monthly" @selected(request('cycle') === 'monthly')>Monthly</option>
                    <option value="annual" @selected(request('cycle') === 'annual')>Annual</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'status', 'cycle']))
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Plan</th>
                    <th class="py-2 fw-medium">Billing Cycle</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="py-2 fw-medium">Started</th>
                    <th class="py-2 fw-medium">Ends / Trial Ends</th>
                    <th class="pe-4 py-2 fw-medium text-end">Action</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($subscriptions as $sub)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold">
                            @if ($sub->company)
                                <a href="{{ route('admin.companies.show', $sub->company) }}" class="text-navy text-decoration-none">{{ $sub->company->name }}</a>
                            @else
                                <span class="text-muted-ui">Deleted Company</span>
                            @endif
                        </td>
                        <td class="fw-medium text-navy">{{ $sub->plan?->name ?? 'None' }}</td>
                        <td class="text-muted-ui">{{ ucfirst($sub->billing_cycle) }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $sub->status === 'active' ? '#27815C' : ($sub->status === 'trialing' ? '#F59E0B' : '#DC2626') }};"></span>
                                {{ ucfirst(str_replace('_', ' ', $sub->status)) }}
                            </span>
                        </td>
                        <td class="text-muted-ui">{{ $sub->starts_at?->format('Y-m-d') ?? '—' }}</td>
                        <td class="text-muted-ui">{{ ($sub->trial_ends_at ?? $sub->ends_at)?->format('Y-m-d') ?? '—' }}</td>
                        <td class="pe-4 text-end">
                            @if ($sub->company)
                                <a href="{{ route('admin.companies.show', $sub->company) }}" class="btn shadcn-btn-outline btn-sm py-1 px-2">Manage</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted-ui py-5">No subscriptions matched your filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($subscriptions->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $subscriptions->links() }}
        </div>
    @endif
</div>

{{-- Recent Invoices Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="px-3 px-md-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
        <div>
            <div class="fw-semibold text-navy">Recent Invoices</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Latest billing records across tenant accounts</div>
        </div>
        <span class="small text-muted-ui tabular-nums">{{ $invoices->count() }} recent</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Invoice #</th>
                    <th class="py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Amount</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="py-2 fw-medium">Billing Period</th>
                    <th class="pe-4 py-2 fw-medium text-end">Paid At</th>
                </tr>
            </thead>
            <tbody class="tabular-nums">
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="ps-4 fw-semibold text-navy">{{ $inv->invoice_number }}</td>
                        <td>{{ $inv->company?->name ?? 'N/A' }}</td>
                        <td class="fw-semibold text-navy">${{ number_format((float) $inv->amount, 2) }}</td>
                        <td>
                            <span class="badge rounded-1 fw-medium" style="background: var(--ui-accent-soft); color: var(--ui-accent);">{{ ucfirst($inv->status) }}</span>
                        </td>
                        <td class="text-muted-ui">{{ $inv->billing_period_start?->toDateString() }} to {{ $inv->billing_period_end?->toDateString() }}</td>
                        <td class="pe-4 text-end text-muted-ui">{{ $inv->paid_at?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted-ui py-4">No invoices recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
