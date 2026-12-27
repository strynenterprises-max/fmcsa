@extends('layouts.admin')
@section('title', 'Billing Overview')
@section('page_title', 'Billing & Revenue Overview')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Billing &amp; Revenue Overview</h1>
        <p class="text-muted-ui small mb-0">
            Standard rate: ${{ number_format((float) $setting->standard_collection_rate, 2) }} {{ $setting->currency }} per successful collection &middot; {{ $currentPeriod }}
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.invoices.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-receipt"></i>
            <span>Invoices &amp; Payments</span>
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

{{-- 4-Card Analytics KPI Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>This Month Usage</span>
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['current_month_usage'] }}</div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">{{ number_format($analytics['current_month_collections']) }} collections</div>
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

<div class="row g-4">
    <div class="col-lg-5">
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

    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">
                Company Usage &amp; Receivables ({{ $currentPeriod }})
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Company</th>
                            <th class="py-2 fw-medium text-end">Collections</th>
                            <th class="py-2 fw-medium text-end">Month Usage</th>
                            <th class="py-2 fw-medium text-end">Outstanding</th>
                            <th class="py-2 fw-medium">Status</th>
                            <th class="pe-4 py-2 fw-medium text-end">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $comp)
                            @php $bStatus = $comp->billingSetting?->billing_status ?? 'active'; @endphp
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-navy">{{ $comp->name }}</td>
                                <td class="text-end">{{ number_format((int) ($comp->month_collections_count ?? 0)) }}</td>
                                <td class="text-end fw-medium text-navy">${{ number_format((float) ($comp->month_usage_sum ?? 0), 2) }}</td>
                                <td class="text-end">${{ number_format((float) ($comp->outstanding_sum ?? 0), 2) }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 text-navy" style="font-size: 0.74rem;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $bStatus === 'active' ? '#27815C' : '#DC2626' }};"></span>
                                        {{ ucfirst($bStatus) }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('admin.billing.companies.show', $comp) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Billing</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
