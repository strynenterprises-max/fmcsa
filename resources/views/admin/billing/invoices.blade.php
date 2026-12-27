@extends('layouts.admin')
@section('title', 'Invoices & Payments')
@section('page_title', 'Invoices & Payments')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Monthly Invoices &amp; Payments</h1>
        <p class="text-muted-ui small mb-0">Generate monthly postpaid invoices, monitor payment terms ({{ $setting->invoice_due_days }} days), and reconcile customer payments.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-graph-up"></i>
            <span>Billing Overview</span>
        </a>
        <a href="{{ route('admin.billing.settings.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-sliders"></i>
            <span>Pricing &amp; Terms</span>
        </a>
        <a href="{{ route('admin.billing.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.billing.invoices.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Total Invoices</span>
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($invoiceStats['total_count']) }}</div>
                <div class="text-muted-ui" style="font-size: 0.74rem;">All billing periods</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.billing.invoices.index', ['status' => 'paid']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Cash Collected</span>
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="fs-3 fw-bold text-accent tabular-nums my-2">${{ $invoiceStats['collected_total'] }}</div>
                <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">{{ number_format($invoiceStats['paid_count']) }} paid invoices</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.billing.invoices.index', ['status' => 'issued']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Open Receivables</span>
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $invoiceStats['outstanding_total'] }}</div>
                <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">{{ number_format($invoiceStats['issued_count']) }} issued / partial</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('admin.billing.invoices.index', ['status' => 'overdue']) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                    <span>Overdue Invoices</span>
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format($invoiceStats['overdue_count']) }}</div>
                <div class="{{ $invoiceStats['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }}" style="font-size: 0.74rem;">Past {{ $setting->invoice_due_days }}-day due date</div>
            </div>
        </a>
    </div>
</div>

{{-- Monthly Invoice Generator Card --}}
<div class="shadcn-card p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <div class="fw-semibold text-navy">Run Monthly Invoice Generation</div>
            <div class="text-muted-ui small">Safely aggregate unbilled collections for a calendar month. Duplicate invoices are prevented automatically.</div>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.billing.generate-invoices') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-sm-4 col-md-3">
            <label class="form-label small fw-medium text-navy">Billing Period</label>
            <input type="month" name="billing_period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ now()->subMonthNoOverflow()->format('Y-m') }}" required>
        </div>
        <div class="col-sm-4 col-md-3">
            <div class="form-check small mb-1">
                <input class="form-check-input" type="checkbox" name="as_draft" value="1" id="asDraft">
                <label class="form-check-label text-navy" for="asDraft">Save as Draft only</label>
            </div>
        </div>
        <div class="col-sm-4 col-md-3">
            <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Generate Monthly Invoices</button>
        </div>
    </form>
</div>

{{-- Main Invoices Table Card --}}
<div class="shadcn-card overflow-hidden">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                @foreach (['' => 'All', 'issued' => 'Issued', 'partially_paid' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'draft' => 'Draft'] as $st => $label)
                    <a href="{{ route('admin.billing.invoices.index', array_filter(['status' => $st ?: null, 'period' => request('period'), 'q' => request('q')])) }}"
                       class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('status', '') === $st ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}"
                       style="font-size: 0.76rem;">{{ $label }}</a>
                @endforeach
            </div>
            <span class="small text-muted-ui tabular-nums">Showing {{ $invoices->count() }} of {{ $invoices->total() }} invoices</span>
        </div>

        <form method="GET" action="{{ route('admin.billing.invoices.index') }}" class="row g-2 align-items-center">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('q') }}" placeholder="Search invoice number or company name...">
                </div>
            </div>
            <div class="col-md-3">
                <input type="month" name="period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ request('period') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Apply Filters</button>
                @if (request()->hasAny(['q', 'status', 'period']))
                    <a href="{{ route('admin.billing.invoices.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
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
                    <th class="py-2 fw-medium">Due Date</th>
                    <th class="py-2 fw-medium">Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $inv)
                    @php
                        $dotColor = match ($inv->status) {
                            'paid' => '#27815C',
                            'overdue' => '#DC2626',
                            'partially_paid' => '#D97706',
                            default => '#64748B',
                        };
                    @endphp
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
                        <td class="text-end fw-semibold text-navy">${{ number_format((float) $inv->outstanding_balance, 2) }}</td>
                        <td class="text-muted-ui">{{ $inv->due_date?->format('M d, Y') ?? 'N/A' }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $dotColor }};"></span>
                                <span>{{ ucwords(str_replace('_', ' ', $inv->status)) }}</span>
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.billing.invoices.show', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Manage</a>
                                <a href="{{ route('admin.billing.invoices.pdf', $inv) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted-ui py-5">
                            <i class="bi bi-receipt fs-3 d-block mb-2"></i>
                            No invoices found.
                        </td>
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
