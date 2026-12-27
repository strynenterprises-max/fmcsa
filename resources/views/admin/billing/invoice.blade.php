@extends('layouts.admin')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page_title', 'Manage Invoice')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.billing.index') }}" class="text-muted-ui text-decoration-none">Usage Billing</a></li>
                <li class="breadcrumb-item active text-navy fw-medium">{{ $invoice->invoice_number }}</li>
            </ol>
        </nav>
        <h1 class="h5 fw-bold text-navy mb-0">{{ $invoice->invoice_number }} &middot; {{ $invoice->company?->name }}</h1>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if ($invoice->status === 'draft')
            <form method="POST" action="{{ route('admin.billing.invoices.issue', $invoice) }}">
                @csrf
                <button type="submit" class="btn shadcn-btn-accent btn-sm">Issue Invoice</button>
            </form>
        @endif
        <a href="{{ route('admin.billing.invoices.pdf', $invoice) }}" class="btn shadcn-btn-dark btn-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Download PDF</span>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden mb-4">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Invoice Summary &amp; Line Items</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Description</th>
                            <th class="py-2 fw-medium text-end">Qty</th>
                            <th class="py-2 fw-medium text-end">Rate</th>
                            <th class="pe-4 py-2 fw-medium text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td class="ps-4 py-3 text-navy fw-medium">{{ $item->description }}</td>
                                <td class="text-end">{{ number_format($item->quantity) }}</td>
                                <td class="text-end">${{ number_format((float) $item->unit_price, 4) }}</td>
                                <td class="pe-4 text-end fw-semibold">${{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-top">
                        <tr><td colspan="3" class="ps-4 py-2 text-end text-muted-ui">Total</td><td class="pe-4 py-2 text-end fw-semibold">${{ number_format((float) $invoice->total_amount, 2) }}</td></tr>
                        <tr><td colspan="3" class="ps-4 py-2 text-end text-muted-ui">Paid</td><td class="pe-4 py-2 text-end text-accent fw-semibold">${{ number_format((float) $invoice->amount_paid, 2) }}</td></tr>
                        <tr><td colspan="3" class="ps-4 py-3 text-end fw-bold text-navy">Outstanding Balance</td><td class="pe-4 py-3 text-end fw-bold text-navy">${{ number_format((float) $invoice->outstanding_balance, 2) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="shadcn-card overflow-hidden">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">Payment History</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr><th class="ps-4 py-2">Date</th><th class="py-2">Reference</th><th class="py-2">Method</th><th class="pe-4 py-2 text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($invoice->payments as $p)
                            <tr>
                                <td class="ps-4 py-2 text-muted-ui">{{ $p->payment_date?->format('Y-m-d') }}</td>
                                <td class="fw-medium text-navy">{{ $p->payment_reference }}</td>
                                <td class="text-uppercase text-muted-ui">{{ str_replace('_', ' ', $p->payment_method) }}</td>
                                <td class="pe-4 text-end text-accent fw-semibold">${{ number_format((float) $p->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted-ui py-4">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="shadcn-card p-4">
            <div class="fw-semibold text-navy mb-3">Record Manual Payment</div>
            @if ($invoice->status === 'paid')
                <div class="p-3 rounded-2 small" style="background: var(--ui-accent-soft); color: var(--ui-accent);">
                    This invoice is paid in full ({{ $invoice->paid_at?->format('M d, Y') }}).
                </div>
            @else
                <form method="POST" action="{{ route('admin.billing.invoices.payments', $invoice) }}" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label class="form-label small fw-medium text-navy">Payment Amount (USD)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $invoice->outstanding_balance }}" name="amount" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $invoice->outstanding_balance }}" required>
                    </div>
                    <div>
                        <label class="form-label small fw-medium text-navy">Payment Reference #</label>
                        <input type="text" name="payment_reference" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" placeholder="e.g. WIRE-2027-001" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-medium text-navy">Method</label>
                            <select name="payment_method" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="ach">ACH</option>
                                <option value="card">Card</option>
                                <option value="check">Check</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-medium text-navy">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ now()->toDateString() }}" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label small fw-medium text-navy">Notes</label>
                        <textarea name="notes" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn shadcn-btn-dark btn-sm">Record Payment</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
