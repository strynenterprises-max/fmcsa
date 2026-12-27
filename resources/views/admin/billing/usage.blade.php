@extends('layouts.admin')
@section('title', 'Usage Records')
@section('page_title', 'Platform Usage Records')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Platform Usage Records</h1>
        <p class="text-muted-ui small mb-0">Immutable billable collection ledger across all companies with historical unit pricing.</p>
    </div>
    <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Billing Overview</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Total Billable Events</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($usageStats['total_records']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Current Month Events</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($usageStats['current_month_count']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Unbilled Usage</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $usageStats['unbilled_usd'] }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Invoiced Usage</div><div class="fs-3 fw-bold text-accent tabular-nums my-2">${{ $usageStats['invoiced_usd'] }}</div></div></div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5"><input type="text" name="q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search company, carrier, or USDOT..."></div>
            <div class="col-md-3"><input type="month" name="period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ request('period') }}"></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Statuses</option>
                    <option value="unbilled" @selected(request('status') === 'unbilled')>Unbilled</option>
                    <option value="invoiced" @selected(request('status') === 'invoiced')>Invoiced</option>
                    <option value="void" @selected(request('status') === 'void')>Void</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                @if (request()->hasAny(['q', 'period', 'status']))<a href="{{ route('admin.billing.usage.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>@endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Date</th>
                    <th class="py-2">Company</th>
                    <th class="py-2">Carrier</th>
                    <th class="py-2">User</th>
                    <th class="py-2">Period</th>
                    <th class="py-2">Status</th>
                    <th class="pe-4 py-2 text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $rec)
                    <tr>
                        <td class="ps-4 py-2 text-muted-ui">{{ $rec->created_at->format('Y-m-d H:i') }}</td>
                        <td class="fw-semibold text-navy"><a href="{{ route('admin.billing.companies.show', $rec->company_id) }}" class="text-navy text-decoration-none">{{ $rec->company?->name ?? 'N/A' }}</a></td>
                        <td class="text-muted-ui">{{ $rec->carrier?->legal_name ?? 'Carrier #'.$rec->carrier_id }}</td>
                        <td class="text-muted-ui">{{ $rec->user?->name ?? 'System' }}</td>
                        <td class="text-muted-ui">{{ $rec->billing_period }}</td>
                        <td>{{ ucfirst($rec->status) }}</td>
                        <td class="pe-4 text-end fw-semibold text-navy">${{ number_format((float) $rec->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted-ui py-5">No usage records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($records->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $records->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
