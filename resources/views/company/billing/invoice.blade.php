@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page_title', 'Invoice ' . $invoice->invoice_number)
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('company.billing.index') }}" class="text-muted-ui text-decoration-none">Billing &amp; Usage</a></li>
                <li class="breadcrumb-item active text-navy fw-medium">{{ $invoice->invoice_number }}</li>
            </ol>
        </nav>
        <h1 class="h5 fw-bold text-navy mb-0">Invoice {{ $invoice->invoice_number }}</h1>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('company.billing.invoices.pdf', $invoice) }}" class="btn shadcn-btn-dark btn-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Download PDF</span>
        </a>
    </div>
</div>

<div class="shadcn-card p-4 mb-4">
    <div class="row g-3 small tabular-nums">
        <div class="col-6 col-md-3">
            <div class="text-muted-ui">Billing Period</div>
            <div class="fw-semibold text-navy mt-1">{{ $invoice->period_start?->format('M d, Y') }} &ndash; {{ $invoice->period_end?->format('M d, Y') }}</div>
        </div>
        <div class="col-6 col-md-2">
            <div class="text-muted-ui">Issue Date</div>
            <div class="fw-semibold text-navy mt-1">{{ $invoice->issue_date?->format('M d, Y') ?? 'Draft' }}</div>
        </div>
        <div class="col-6 col-md-2">
            <div class="text-muted-ui">Due Date</div>
            <div class="fw-semibold text-navy mt-1">{{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</div>
        </div>
        <div class="col-6 col-md-2">
            <div class="text-muted-ui">Status</div>
            <div class="fw-semibold text-navy mt-1 text-uppercase">{{ str_replace('_', ' ', $invoice->status) }}</div>
        </div>
        <div class="col-12 col-md-3 text-md-end">
            <div class="text-muted-ui">Outstanding Balance</div>
            <div class="fs-4 fw-bold text-navy">${{ number_format((float) $invoice->outstanding_balance, 2) }}</div>
        </div>
    </div>
</div>

<div class="shadcn-card overflow-hidden mb-4">
    <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Line Items</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Description</th>
                    <th class="py-2 fw-medium text-end">Collections</th>
                    <th class="py-2 fw-medium text-end">Unit Price</th>
                    <th class="pe-4 py-2 fw-medium text-end">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td class="ps-4 py-3 text-navy fw-medium">{{ $item->description }}</td>
                        <td class="text-end">{{ number_format($item->quantity) }}</td>
                        <td class="text-end">${{ number_format((float) $item->unit_price, 4) }}</td>
                        <td class="pe-4 text-end fw-semibold text-navy">${{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="border-top">
                <tr>
                    <td colspan="3" class="ps-4 py-2 text-end text-muted-ui">Subtotal</td>
                    <td class="pe-4 py-2 text-end fw-semibold text-navy">${{ number_format((float) $invoice->subtotal, 2) }}</td>
                </tr>
                @if ((float) $invoice->tax_amount > 0)
                    <tr>
                        <td colspan="3" class="ps-4 py-2 text-end text-muted-ui">Tax</td>
                        <td class="pe-4 py-2 text-end fw-semibold text-navy">${{ number_format((float) $invoice->tax_amount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="3" class="ps-4 py-2 text-end text-muted-ui">Amount Paid</td>
                    <td class="pe-4 py-2 text-end text-accent fw-semibold">${{ number_format((float) $invoice->amount_paid, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="ps-4 py-3 text-end fw-bold text-navy">Outstanding Balance</td>
                    <td class="pe-4 py-3 text-end fw-bold text-navy">${{ number_format((float) $invoice->outstanding_balance, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@if ($invoice->payments->isNotEmpty())
    <div class="shadcn-card overflow-hidden">
        <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Recorded Payments</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 small tabular-nums">
                <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                    <tr>
                        <th class="ps-4 py-2 fw-medium">Date</th>
                        <th class="py-2 fw-medium">Reference</th>
                        <th class="py-2 fw-medium">Method</th>
                        <th class="pe-4 py-2 fw-medium text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->payments as $payment)
                        <tr>
                            <td class="ps-4 py-2 text-muted-ui">{{ $payment->payment_date?->format('Y-m-d') }}</td>
                            <td class="fw-medium text-navy">{{ $payment->payment_reference }}</td>
                            <td class="text-uppercase text-muted-ui">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="pe-4 text-end fw-semibold text-accent">${{ number_format((float) $payment->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
