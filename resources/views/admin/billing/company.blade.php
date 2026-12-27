@extends('layouts.admin')
@section('title', $company->name . ' — Billing')
@section('page_title', 'Company Billing Profile')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.billing.index') }}" class="text-muted-ui text-decoration-none">Usage Billing</a></li>
                <li class="breadcrumb-item active text-navy fw-medium">{{ $company->name }}</li>
            </ol>
        </nav>
        <h1 class="h5 fw-bold text-navy mb-0">{{ $company->name }} &mdash; Billing &amp; Usage</h1>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if ($companyBillingSetting->isSuspended())
            <form method="POST" action="{{ route('admin.billing.companies.activate', $company) }}">
                @csrf
                <button type="submit" class="btn shadcn-btn-accent btn-sm">Reactivate Billing</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.billing.companies.suspend', $company) }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Suspend Billing Access</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Month Collections</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($summary['collections_count']) }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">{{ $summary['billing_cycle_label'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Current Month Usage</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $summary['accumulated_charges'] }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Est. invoice: ${{ $summary['estimated_month_end_invoice'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Outstanding Balance</div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $summary['outstanding_balance'] }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Status: {{ $summary['payment_status'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="text-muted-ui small">Billing Access</div>
            <div class="fs-4 fw-bold text-navy my-2 text-capitalize">{{ $companyBillingSetting->billing_status }}</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Cap: {{ $summary['spending_limit'] ? '$'.$summary['spending_limit'] : 'Unlimited' }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-3">Company Risk &amp; Spending Limits</div>
            <form method="POST" action="{{ route('admin.billing.companies.limits', $company) }}" class="d-grid gap-3 mb-4">
                @csrf @method('PUT')
                <div>
                    <label class="form-label small fw-medium text-navy">Monthly Spending Limit (USD)</label>
                    <input type="number" step="0.01" min="0" name="monthly_spending_limit" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $companyBillingSetting->monthly_spending_limit }}" placeholder="Unlimited">
                </div>
                <div>
                    <label class="form-label small fw-medium text-navy">Max Outstanding Balance (USD)</label>
                    <input type="number" step="0.01" min="0" name="max_outstanding_balance" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $companyBillingSetting->max_outstanding_balance }}" placeholder="Use global default">
                </div>
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Save Company Limits</button>
            </form>

            <div class="fw-semibold text-navy mb-2 pt-3 border-top" style="border-color: var(--ui-border) !important;">Issue Billing Adjustment / Refund</div>
            <form method="POST" action="{{ route('admin.billing.companies.adjustments', $company) }}" class="d-grid gap-2">
                @csrf
                <div class="row g-2">
                    <div class="col-6">
                        <select name="adjustment_type" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                            <option value="credit">Credit</option>
                            <option value="refund">Refund</option>
                            <option value="debit">Debit</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" placeholder="Amount ($)" required>
                    </div>
                </div>
                <select name="invoice_id" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">Account-level adjustment (no invoice)</option>
                    @foreach ($invoices as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->invoice_number }} (${{ number_format((float) $inv->outstanding_balance, 2) }} due)</option>
                    @endforeach
                </select>
                <input type="text" name="reason" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" placeholder="Audit reason..." required>
                <button type="submit" class="btn shadcn-btn-outline btn-sm">Record Adjustment</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <span class="fw-semibold text-navy">Company Invoices</span>
                <form method="POST" action="{{ route('admin.billing.generate-invoices') }}" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $company->id }}">
                    <input type="month" name="billing_period" class="form-control form-control-sm shadow-none" style="width: auto; border-color: var(--ui-border);" value="{{ now()->format('Y-m') }}">
                    <button type="submit" class="btn shadcn-btn-dark btn-sm">Generate Invoice</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Invoice #</th>
                            <th class="py-2 fw-medium">Period</th>
                            <th class="py-2 fw-medium text-end">Total</th>
                            <th class="py-2 fw-medium text-end">Outstanding</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="pe-4 py-2 fw-medium text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $inv)
                            <tr>
                                <td class="ps-4 py-2 fw-semibold text-navy">{{ $inv->invoice_number }}</td>
                                <td class="text-muted-ui">{{ $inv->billing_period }}</td>
                                <td class="text-end">${{ number_format((float) $inv->total_amount, 2) }}</td>
                                <td class="text-end fw-semibold">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $inv->status)) }}</td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('admin.billing.invoices.show', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted-ui py-4">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Usage History --}}
<div class="shadcn-card overflow-hidden">
    <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Usage Ledger</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Date</th>
                    <th class="py-2 fw-medium">Carrier</th>
                    <th class="py-2 fw-medium">User</th>
                    <th class="py-2 fw-medium">Period</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usageRecords as $rec)
                    <tr>
                        <td class="ps-4 py-2 text-muted-ui">{{ $rec->created_at->format('Y-m-d H:i') }}</td>
                        <td class="fw-medium text-navy">{{ $rec->carrier?->legal_name ?? 'Carrier #'.$rec->carrier_id }}</td>
                        <td class="text-muted-ui">{{ $rec->user?->name ?? 'System' }}</td>
                        <td class="text-muted-ui">{{ $rec->billing_period }}</td>
                        <td>{{ ucfirst($rec->status) }}</td>
                        <td class="pe-4 text-end fw-semibold text-navy">${{ number_format((float) $rec->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted-ui py-4">No billable collections recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($usageRecords->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $usageRecords->links() }}</div>
    @endif
</div>
@endsection
