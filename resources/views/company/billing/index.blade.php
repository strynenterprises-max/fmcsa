@extends('layouts.app')
@section('title', 'Billing & Usage')
@section('page_title', 'Usage Summary')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Monthly Usage Summary</h1>
        <p class="text-muted-ui small mb-0">
            ${{ $summary['rate_per_collection'] }} {{ $summary['currency'] }} per successful carrier collection &middot; {{ $summary['billing_cycle_label'] }}
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.billing.invoices.index') }}" class="shadcn-btn-outline text-decoration-none">Monthly Invoices</a>
        <a href="{{ route('company.billing.usage.index') }}" class="shadcn-btn-outline text-decoration-none">Usage Ledger</a>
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
            <div class="{{ $summary['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }}" style="font-size: 0.74rem;">Status: {{ $summary['payment_status'] }}</div>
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

<div class="row g-4">
    <div class="col-lg-5">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-1">Spending Limit &amp; Alerts</div>
            <p class="text-muted-ui small mb-3">Set an optional monthly spending cap. Warnings trigger at 80% and billable collections pause at 100%.</p>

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

    <div class="col-lg-7">
        <div class="shadcn-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-navy">Recent Invoices &amp; Alerts</span>
                    <a href="{{ route('company.billing.invoices.index') }}" class="small text-muted-ui text-decoration-none">All invoices &#8599;</a>
                </div>

                @if ($recentInvoices->isNotEmpty())
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0 small tabular-nums">
                            <thead style="color: var(--ui-text-muted);">
                                <tr>
                                    <th class="fw-medium">Invoice</th>
                                    <th class="fw-medium">Period</th>
                                    <th class="fw-medium text-end">Total</th>
                                    <th class="fw-medium text-end">Due</th>
                                    <th class="fw-medium text-end">PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentInvoices as $inv)
                                    <tr>
                                        <td class="fw-semibold text-navy"><a href="{{ route('company.billing.invoices.show', $inv) }}" class="text-navy text-decoration-none">{{ $inv->invoice_number }}</a></td>
                                        <td class="text-muted-ui">{{ $inv->billing_period }}</td>
                                        <td class="text-end">${{ number_format((float) $inv->total_amount, 2) }}</td>
                                        <td class="text-end">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                                        <td class="text-end"><a href="{{ route('company.billing.invoices.pdf', $inv) }}" class="text-navy text-decoration-none">PDF</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="small text-muted-ui mb-3">No monthly invoices issued yet. Usage is billed at month-end.</p>
                @endif
            </div>

            @if ($notifications->isNotEmpty())
                <div class="pt-3 border-top" style="border-color: var(--ui-border) !important;">
                    <div class="small fw-semibold text-navy mb-2">Billing Notifications</div>
                    <div class="d-flex flex-column gap-2 small">
                        @foreach ($notifications->take(3) as $notif)
                            <div class="p-2 px-3 rounded-2 border" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                                <div class="fw-medium text-navy">{{ $notif->title }}</div>
                                <div class="text-muted-ui" style="font-size: 0.74rem;">{{ $notif->message }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
