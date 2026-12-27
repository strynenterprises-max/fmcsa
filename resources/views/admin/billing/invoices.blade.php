@extends('layouts.admin')
@section('title', 'Invoices & Payments')
@section('page_title', 'Invoices & Payments')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Monthly Invoices &amp; Payments</h1>
        <p class="text-muted-ui small mb-0">Generate monthly postpaid invoices, track due dates, and record customer payments.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Billing Overview</a>
        <a href="{{ route('admin.billing.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

<div class="shadcn-card p-4 mb-4">
    <div class="fw-semibold text-navy mb-2">Run Monthly Invoice Generation</div>
    <p class="text-muted-ui small mb-3">Safely aggregate unbilled collections for a calendar month. Duplicate invoices are prevented automatically.</p>
    <form method="POST" action="{{ route('admin.billing.generate-invoices') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-sm-4 col-md-3">
            <label class="form-label small fw-medium text-navy">Billing Period</label>
            <input type="month" name="billing_period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ now()->subMonthNoOverflow()->format('Y-m') }}" required>
        </div>
        <div class="col-sm-4 col-md-3">
            <div class="form-check small mb-2">
                <input class="form-check-input" type="checkbox" name="as_draft" value="1" id="asDraft">
                <label class="form-check-label text-navy" for="asDraft">Save as Draft only</label>
            </div>
        </div>
        <div class="col-sm-4 col-md-3">
            <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Generate Monthly Invoices</button>
        </div>
    </form>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                @foreach (['' => 'All', 'issued' => 'Issued', 'partially_paid' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'draft' => 'Draft'] as $st => $label)
                    <a href="{{ route('admin.billing.invoices.index', $st ? ['status' => $st] : []) }}"
                       class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status', '') === $st ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                       style="font-size: 0.76rem;">{{ $label }}</a>
                @endforeach
            </div>
            <form method="GET" class="d-flex gap-2">
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <input type="text" name="q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Invoice # or company...">
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Search</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Invoice #</th>
                    <th class="py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium">Period</th>
                    <th class="py-2 fw-medium text-end">Collections</th>
                    <th class="py-2 fw-medium text-end">Total</th>
                    <th class="py-2 fw-medium text-end">Paid</th>
                    <th class="py-2 fw-medium text-end">Outstanding</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $inv)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold text-navy">
                            <a href="{{ route('admin.billing.invoices.show', $inv) }}" class="text-navy text-decoration-none">{{ $inv->invoice_number }}</a>
                        </td>
                        <td>
                            <a href="{{ route('admin.billing.companies.show', $inv->company_id) }}" class="text-navy text-decoration-none fw-medium">{{ $inv->company?->name ?? 'N/A' }}</a>
                        </td>
                        <td class="text-muted-ui">{{ $inv->billing_period }}</td>
                        <td class="text-end">{{ number_format($inv->total_collections) }}</td>
                        <td class="text-end fw-medium text-navy">${{ number_format((float) $inv->total_amount, 2) }}</td>
                        <td class="text-end text-accent">${{ number_format((float) $inv->amount_paid, 2) }}</td>
                        <td class="text-end fw-semibold">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $inv->status)) }}</td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.billing.invoices.show', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted-ui py-5">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($invoices->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
