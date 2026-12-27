@extends('layouts.app')
@section('title', 'Billing & Usage')
@section('page_title', 'Billing & Usage')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Monthly Usage &amp; Postpaid Billing</h1>
        <p class="text-muted-ui small mb-0">
            Pay only ${{ $summary['rate_per_collection'] }} {{ $summary['currency'] }} per successful carrier collection &middot; Billing cycle: {{ $summary['billing_cycle_label'] }}
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.scraping-history') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-clock-history"></i>
            <span>Scraping History</span>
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
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Successful Collections</span>
                <i class="bi bi-truck"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($summary['collections_count']) }}</div>
            <div class="text-accent fw-medium" style="font-size: 0.74rem;">Rate: ${{ $summary['rate_per_collection'] }} / collection</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Current Month Usage</span>
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $summary['accumulated_charges'] }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Est. month-end: ${{ $summary['estimated_month_end_invoice'] }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Outstanding Balance</span>
                <i class="bi bi-receipt"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $summary['outstanding_balance'] }}</div>
            <div class="{{ $summary['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }}" style="font-size: 0.74rem;">
                Status: {{ $summary['payment_status'] }}
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Next Invoice Date</span>
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="fs-5 fw-bold text-navy tabular-nums my-2">{{ $summary['next_invoice_date'] }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Failed &amp; duplicate views: $0.00</div>
        </div>
    </div>
</div>

{{-- Spending Limit + Notifications + Invoices --}}
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-1">Spending Limit &amp; Alerts</div>
            <p class="text-muted-ui small mb-3">Set an optional monthly spending cap. We warn at 80% and pause new billable collections at 100%.</p>

            @if ($summary['spending_limit'])
                <div class="mb-3 p-3 rounded-2 border" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                    <div class="d-flex justify-content-between small mb-1 tabular-nums">
                        <span class="fw-medium text-navy">${{ $summary['accumulated_charges'] }} used</span>
                        <span class="text-muted-ui">Cap: ${{ $summary['spending_limit'] }}</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar {{ ($summary['spending_limit_percent'] ?? 0) >= 100 ? 'bg-danger' : (($summary['spending_limit_percent'] ?? 0) >= 80 ? 'bg-warning' : 'bg-success') }}"
                             style="width: {{ min(100, $summary['spending_limit_percent'] ?? 0) }}%;"></div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('company.billing.spending-limit') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-medium text-navy">Monthly Spending Limit (USD)</label>
                    <input type="number" step="0.01" min="0" name="monthly_spending_limit"
                           class="form-control form-control-sm shadow-none tabular-nums"
                           style="border-color: var(--ui-border);"
                           value="{{ old('monthly_spending_limit', $companyBillingSetting->monthly_spending_limit) }}"
                           placeholder="Leave blank for no limit">
                </div>
                <div class="form-check mb-2 small">
                    <input class="form-check-input" type="checkbox" name="alert_threshold_80" value="1" id="alert80" @checked($companyBillingSetting->alert_threshold_80)>
                    <label class="form-check-label text-navy" for="alert80">Warn at 80% of monthly limit</label>
                </div>
                <div class="form-check mb-3 small">
                    <input class="form-check-input" type="checkbox" name="alert_threshold_100" value="1" id="alert100" @checked($companyBillingSetting->alert_threshold_100)>
                    <label class="form-check-label text-navy" for="alert100">Alert &amp; pause at 100% limit</label>
                </div>
                <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Save Spending Controls</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <span class="fw-semibold text-navy">Monthly Invoices</span>
                <span class="small text-muted-ui tabular-nums">{{ $invoices->count() }} {{ \Illuminate\Support\Str::plural('invoice', $invoices->count()) }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Invoice #</th>
                            <th class="py-2 fw-medium">Period</th>
                            <th class="py-2 fw-medium text-end">Collections</th>
                            <th class="py-2 fw-medium text-end">Total</th>
                            <th class="py-2 fw-medium text-end">Outstanding</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $inv)
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-navy">
                                    <a href="{{ route('company.billing.invoices.show', $inv) }}" class="text-navy text-decoration-none">{{ $inv->invoice_number }}</a>
                                </td>
                                <td class="text-muted-ui">{{ $inv->billing_period }}</td>
                                <td class="text-end">{{ number_format($inv->total_collections) }}</td>
                                <td class="text-end fw-medium text-navy">${{ number_format((float) $inv->total_amount, 2) }}</td>
                                <td class="text-end">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="background: {{ $inv->status === 'paid' ? 'var(--ui-accent-soft)' : ($inv->status === 'overdue' ? '#FEF2F2' : 'var(--ui-muted)') }}; color: {{ $inv->status === 'paid' ? 'var(--ui-accent)' : ($inv->status === 'overdue' ? '#DC2626' : 'var(--ui-text)') }}; font-size: 0.7rem;">
                                        {{ ucwords(str_replace('_', ' ', $inv->status)) }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('company.billing.invoices.show', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">View</a>
                                        <a href="{{ route('company.billing.invoices.pdf', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted-ui py-5">No monthly invoices generated yet. Usage accumulates during the month and is invoiced at month-end.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if ($notifications->isNotEmpty())
    <div class="shadcn-card p-3 p-md-4 mb-4">
        <div class="fw-semibold text-navy mb-2">Recent Billing Notifications</div>
        <div class="d-flex flex-column gap-2 small">
            @foreach ($notifications->take(4) as $notif)
                <div class="p-2 px-3 rounded-2 border d-flex justify-content-between align-items-center" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                    <div>
                        <strong class="text-navy">{{ $notif->title }}</strong>
                        <span class="text-muted-ui ms-2">{{ $notif->message }}</span>
                    </div>
                    <span class="text-muted-ui tabular-nums flex-shrink-0 ms-2" style="font-size: 0.72rem;">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Itemized Usage History Table --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <span class="fw-semibold text-navy">Billable Collection Ledger</span>
            <span class="small text-muted-ui tabular-nums">Showing {{ $usageRecords->count() }} of {{ $usageRecords->total() }} billable collections</span>
        </div>

        <form method="GET" action="{{ route('company.billing.index') }}" class="row g-2 align-items-center">
            <div class="col-6 col-md-2">
                <input type="date" name="from" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('from') }}">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="to" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('to') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="user_id" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Users</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((int) request('user_id') === $member->id)>{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Statuses</option>
                    <option value="unbilled" @selected(request('status') === 'unbilled')>Unbilled</option>
                    <option value="invoiced" @selected(request('status') === 'invoiced')>Invoiced</option>
                    <option value="void" @selected(request('status') === 'void')>Void</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="carrier_q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('carrier_q') }}" placeholder="Carrier / USDOT / MC">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                @if (request()->hasAny(['from', 'to', 'user_id', 'status', 'carrier_q']))
                    <a href="{{ route('company.billing.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Date &amp; Time</th>
                    <th class="py-2 fw-medium">Carrier</th>
                    <th class="py-2 fw-medium">USDOT / MC</th>
                    <th class="py-2 fw-medium">Initiating User</th>
                    <th class="py-2 fw-medium">Billing Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Charge</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usageRecords as $record)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui">{{ $record->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            @if ($record->carrier)
                                <a href="{{ route('company.carriers.show', $record->carrier) }}" class="fw-semibold text-navy text-decoration-none">{{ $record->carrier->legal_name ?? 'Carrier #'.$record->carrier_id }}</a>
                            @else
                                <span class="text-muted-ui">Unavailable</span>
                            @endif
                        </td>
                        <td class="text-muted-ui">{{ $record->carrier?->usdot_number ?? '—' }} {{ $record->carrier?->mc_number ? '/ '.$record->carrier->mc_number : '' }}</td>
                        <td class="text-muted-ui">{{ $record->user?->name ?? 'System' }}</td>
                        <td>
                            <span class="badge rounded-pill" style="background: {{ $record->status === 'invoiced' ? 'var(--ui-accent-soft)' : 'var(--ui-muted)' }}; color: {{ $record->status === 'invoiced' ? 'var(--ui-accent)' : 'var(--ui-text)' }}; font-size: 0.7rem;">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end fw-semibold text-navy">${{ number_format((float) $record->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted-ui py-5">No billable collections recorded yet. Failed and invalid searches are always free.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($usageRecords->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">
            {{ $usageRecords->onEachSide(1)->links() }}
        </div>
    @endif
</div>
@endsection
