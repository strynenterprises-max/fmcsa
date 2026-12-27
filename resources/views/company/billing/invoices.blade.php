@extends('layouts.app')
@section('title', 'Monthly Invoices')
@section('page_title', 'Monthly Invoices')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Monthly Invoices</h1>
        <p class="text-muted-ui small mb-0">Itemized month-end postpaid invoices, payment status, and PDF downloads.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Usage Summary</a>
        <a href="{{ route('company.billing.usage.index') }}" class="shadcn-btn-outline text-decoration-none">Usage Ledger</a>
    </div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Invoice #</th>
                    <th class="py-2 fw-medium">Billing Period</th>
                    <th class="py-2 fw-medium text-end">Collections</th>
                    <th class="py-2 fw-medium text-end">Total</th>
                    <th class="py-2 fw-medium text-end">Paid</th>
                    <th class="py-2 fw-medium text-end">Outstanding</th>
                    <th class="py-2 fw-medium">Due Date</th>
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
                        <td class="text-end text-accent">${{ number_format((float) $inv->amount_paid, 2) }}</td>
                        <td class="text-end fw-semibold">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                        <td class="text-muted-ui">{{ $inv->due_date?->format('M d, Y') ?? 'N/A' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $inv->status)) }}</td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('company.billing.invoices.show', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">View</a>
                                <a href="{{ route('company.billing.invoices.pdf', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">PDF</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted-ui py-5">No monthly invoices generated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($invoices->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $invoices->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
