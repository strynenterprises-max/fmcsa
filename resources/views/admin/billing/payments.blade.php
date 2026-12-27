@extends('layouts.admin')
@section('title', 'Payments')
@section('page_title', 'Payments Ledger')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Payments Ledger</h1>
        <p class="text-muted-ui small mb-0">Verified cash payments recorded across all customer invoices.</p>
    </div>
    <a href="{{ route('admin.billing.invoices.index') }}" class="btn shadcn-btn-dark btn-sm">Open Invoices to Record Payment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Recorded Payments</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($paymentStats['total_count']) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Total Cash Collected</div><div class="fs-3 fw-bold text-accent tabular-nums my-2">${{ $paymentStats['total_collected'] }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Collected This Month</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $paymentStats['month_collected'] }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="shadcn-card p-3 p-md-4 h-100"><div class="text-muted-ui small">Pending Receivables</div><div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $paymentStats['pending_receivables'] }}</div></div></div>
</div>

<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6"><input type="text" name="q" class="form-control form-control-sm shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search reference # or company..."></div>
            <div class="col-md-4">
                <select name="method" class="form-select form-select-sm shadow-none" style="border-color: var(--ui-border);">
                    <option value="">All Payment Methods</option>
                    @foreach (['bank_transfer' => 'Bank Transfer', 'ach' => 'ACH', 'card' => 'Card', 'check' => 'Check', 'manual' => 'Manual'] as $m => $lbl)
                        <option value="{{ $m }}" @selected(request('method') === $m)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                @if (request()->hasAny(['q', 'method']))<a href="{{ route('admin.billing.payments.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>@endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2">Payment Date</th>
                    <th class="py-2">Reference</th>
                    <th class="py-2">Company</th>
                    <th class="py-2">Invoice #</th>
                    <th class="py-2">Method</th>
                    <th class="py-2">Recorded By</th>
                    <th class="pe-4 py-2 text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td class="ps-4 py-3 text-muted-ui">{{ $p->payment_date?->format('Y-m-d') }}</td>
                        <td class="fw-semibold text-navy">{{ $p->payment_reference }}</td>
                        <td>{{ $p->company?->name ?? 'N/A' }}</td>
                        <td>@if ($p->invoice)<a href="{{ route('admin.billing.invoices.show', $p->invoice) }}" class="text-navy text-decoration-none fw-medium">{{ $p->invoice->invoice_number }}</a>@else — @endif</td>
                        <td class="text-uppercase text-muted-ui">{{ str_replace('_', ' ', $p->payment_method) }}</td>
                        <td class="text-muted-ui">{{ $p->recordedByUser?->name ?? 'Admin' }}</td>
                        <td class="pe-4 text-end fw-semibold text-accent">+${{ number_format((float) $p->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted-ui py-5">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($payments->hasPages())
        <div class="px-4 py-3 border-top bg-white" style="border-color: var(--ui-border) !important;">{{ $payments->onEachSide(1)->links() }}</div>
    @endif
</div>
@endsection
