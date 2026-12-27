@extends('layouts.admin')
@section('title', 'Usage Billing')
@section('page_title', 'Usage-Based Billing & Revenue')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">CARRIERNEX Usage Billing &amp; Revenue</h1>
        <p class="text-muted-ui small mb-0">Manage the ${{ number_format((float) $setting->standard_collection_rate, 2) }}/{{ $setting->currency }} collection rate, monthly postpaid invoices, receivables, and company limits.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.export') }}" class="btn shadcn-btn-dark d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Export Billing CSV</span>
        </a>
    </div>
</div>

{{-- 4-Card Analytics KPI Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>This Month Usage</span>
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['current_month_usage'] }}</div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">{{ number_format($analytics['current_month_collections']) }} collections ({{ $currentPeriod }})</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Gross Billed Revenue</span>
                <i class="bi bi-receipt"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['gross_billed'] }}</div>
            <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">Avg/active co: ${{ $analytics['avg_revenue_per_company'] }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Cash Collected</span>
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="fs-3 fw-bold text-accent tabular-nums my-2">${{ $analytics['collected_cash'] }}</div>
            <div class="text-muted-ui tabular-nums" style="font-size: 0.74rem;">{{ $analytics['paid_count'] }} paid invoices</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Outstanding Receivables</span>
                <i class="bi bi-exclamation-circle"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['outstanding_receivables'] }}</div>
            <div class="{{ $analytics['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }} tabular-nums" style="font-size: 0.74rem;">{{ $analytics['overdue_count'] }} overdue invoices</div>
        </div>
    </div>
</div>

{{-- Global Pricing Config + Monthly Invoice Generator + 6-Month Trend --}}
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-3">Pricing &amp; Payment Terms</div>
            <form method="POST" action="{{ route('admin.billing.settings.update') }}" class="d-grid gap-3">
                @csrf @method('PUT')
                <div>
                    <label class="form-label small fw-medium text-navy">Rate Per Successful Collection</label>
                    <input type="number" step="0.00001" min="0" name="standard_collection_rate" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->standard_collection_rate }}" required>
                    <div class="text-muted-ui mt-1" style="font-size: 0.7rem;">Only applies to future collections. Historical invoices remain immutable.</div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Currency</label>
                        <input type="text" maxlength="3" name="currency" class="form-control form-control-sm shadow-none text-uppercase" style="border-color: var(--ui-border);" value="{{ $setting->currency }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Due Days</label>
                        <input type="number" min="1" max="90" name="invoice_due_days" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->invoice_due_days }}" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Tax Rate (%)</label>
                        <input type="number" step="0.01" min="0" max="50" name="tax_rate_percent" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->tax_rate_percent }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-navy">Global Max Balance</label>
                        <input type="number" step="0.01" min="0" name="default_max_outstanding_balance" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->default_max_outstanding_balance }}" placeholder="Optional">
                    </div>
                </div>
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Update Pricing Rules</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-2">Monthly Invoice Generation</div>
            <p class="text-muted-ui small mb-3">Safely generate or issue monthly postpaid invoices for any billing month. Duplicate invoices are prevented automatically.</p>
            <form method="POST" action="{{ route('admin.billing.generate-invoices') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label small fw-medium text-navy">Billing Period (YYYY-MM)</label>
                    <input type="month" name="billing_period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ now()->subMonthNoOverflow()->format('Y-m') }}" required>
                </div>
                <div class="form-check small">
                    <input class="form-check-input" type="checkbox" name="as_draft" value="1" id="asDraft">
                    <label class="form-check-label text-navy" for="asDraft">Save as Draft instead of issuing immediately</label>
                </div>
                <button type="submit" class="btn shadcn-btn-dark btn-sm">Run Monthly Invoice Generation</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="shadcn-card p-4 h-100">
            <div class="fw-semibold text-navy mb-3">6-Month Revenue Trend</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small tabular-nums">
                    <thead style="color: var(--ui-text-muted);">
                        <tr>
                            <th class="fw-medium">Month</th>
                            <th class="fw-medium text-end">Usage</th>
                            <th class="fw-medium text-end">Billed</th>
                            <th class="fw-medium text-end">Cash Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monthlyTrend as $row)
                            <tr>
                                <td class="text-navy fw-medium">{{ $row['period'] }}</td>
                                <td class="text-end">${{ number_format($row['usage'], 2) }}</td>
                                <td class="text-end">${{ number_format($row['billed'], 2) }}</td>
                                <td class="text-end text-accent fw-semibold">${{ number_format($row['collected'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Invoices Table --}}
<div class="shadcn-card overflow-hidden mb-4">
    <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                @foreach (['' => 'All', 'issued' => 'Issued', 'partially_paid' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'draft' => 'Draft'] as $st => $label)
                    <a href="{{ route('admin.billing.index', $st ? ['status' => $st] : []) }}"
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
                        <td>
                            <span class="badge rounded-pill" style="background: {{ $inv->status === 'paid' ? 'var(--ui-accent-soft)' : ($inv->status === 'overdue' ? '#FEF2F2' : 'var(--ui-muted)') }}; color: {{ $inv->status === 'paid' ? 'var(--ui-accent)' : ($inv->status === 'overdue' ? '#DC2626' : 'var(--ui-text)') }}; font-size: 0.7rem;">
                                {{ ucwords(str_replace('_', ' ', $inv->status)) }}
                            </span>
                        </td>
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

{{-- Revenue by Company --}}
<div class="shadcn-card overflow-hidden">
    <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">
        Company Usage &amp; Receivables ({{ $currentPeriod }})
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small tabular-nums">
            <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                <tr>
                    <th class="ps-4 py-2 fw-medium">Company</th>
                    <th class="py-2 fw-medium text-end">Month Collections</th>
                    <th class="py-2 fw-medium text-end">Month Usage</th>
                    <th class="py-2 fw-medium text-end">Outstanding</th>
                    <th class="py-2 fw-medium">Billing Status</th>
                    <th class="pe-4 py-2 fw-medium text-end">Details</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $comp)
                    <tr>
                        <td class="ps-4 py-3 fw-semibold text-navy">{{ $comp->name }}</td>
                        <td class="text-end">{{ number_format((int) ($comp->month_collections_count ?? 0)) }}</td>
                        <td class="text-end fw-medium text-navy">${{ number_format((float) ($comp->month_usage_sum ?? 0), 2) }}</td>
                        <td class="text-end">${{ number_format((float) ($comp->outstanding_sum ?? 0), 2) }}</td>
                        <td>
                            @php $bStatus = $comp->billingSetting?->billing_status ?? 'active'; @endphp
                            <span class="badge rounded-pill" style="background: {{ $bStatus === 'active' ? 'var(--ui-accent-soft)' : '#FEF2F2' }}; color: {{ $bStatus === 'active' ? 'var(--ui-accent)' : '#DC2626' }}; font-size: 0.7rem;">
                                {{ ucfirst($bStatus) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.billing.companies.show', $comp) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Billing Profile</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
