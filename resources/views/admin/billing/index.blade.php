@extends('layouts.admin')
@section('title', 'Billing Overview')
@section('page_title', 'Billing & Revenue Overview')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">Billing &amp; Revenue Overview</h1>
        <p class="text-muted-ui small mb-0">
            Standard rate: ${{ number_format((float) $setting->standard_collection_rate, 2) }} {{ $setting->currency }} per successful collection &middot; {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $currentPeriod)->format('F Y') }}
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

{{-- Row 1: Interactive Revenue Chart + 2x2 KPI Cards (Admin Overview Pattern) --}}
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between"
             x-data="adminBillingChartState()">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold text-navy">Usage &amp; Revenue Trend</div>
                    <div class="text-muted-ui small" x-text="mode === 'daily' ? 'Last 14 days billable usage' : 'Last 6 months usage vs cash collected'"></div>
                </div>
                <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="mode === 'daily' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="mode = 'daily'" style="font-size: 0.75rem;">Daily</button>
                    <button type="button" class="btn btn-sm border-0 rounded-2 px-2 py-1" :class="mode === 'monthly' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui'" @click="mode = 'monthly'" style="font-size: 0.75rem;">Monthly</button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-end mb-3">
                <div class="d-flex gap-4">
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: var(--ui-primary);"></span>
                            <span>Billable Usage</span>
                        </div>
                        <div class="fs-5 fw-bold text-navy tabular-nums">${{ $analytics['current_month_usage'] }}</div>
                    </div>
                    <div>
                        <div class="small text-muted-ui d-flex align-items-center gap-1">
                            <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background: var(--ui-accent);"></span>
                            <span>Cash Collected</span>
                        </div>
                        <div class="fs-5 fw-bold text-accent tabular-nums">${{ $analytics['collected_cash'] }}</div>
                    </div>
                </div>
                <div x-show="hovered" x-cloak class="small px-2 py-1 rounded-2 border bg-light tabular-nums" style="font-size: 0.74rem;">
                    <strong x-text="hovered?.label"></strong>:
                    $<span x-text="Number(hovered?.usage || 0).toFixed(2)"></span>
                    <template x-if="mode === 'monthly'">
                        <span class="text-accent"> / $<span x-text="Number(hovered?.collected || 0).toFixed(2)"></span> paid</span>
                    </template>
                    <template x-if="mode === 'daily'">
                        <span class="text-muted-ui"> (<span x-text="hovered?.collections || 0"></span> cols)</span>
                    </template>
                </div>
            </div>

            <div>
                <div class="d-flex align-items-end justify-content-between gap-2" style="height: 112px;">
                    <template x-for="(item, idx) in activeSeries" :key="idx">
                        <div class="d-flex align-items-end justify-content-center gap-1 flex-grow-1"
                             style="height: 100%; cursor: pointer;"
                             @mouseenter="hovered = item"
                             @mouseleave="hovered = null">
                            <div :style="'width: 10px; background: #172536; border-radius: 3px 3px 0 0; height: ' + Math.max(4, Math.round((Number(item.usage || 0) / maxAmount) * 96)) + 'px'"></div>
                            <template x-if="mode === 'monthly'">
                                <div :style="'width: 10px; background: #27815C; border-radius: 3px 3px 0 0; height: ' + Math.max(4, Math.round((Number(item.collected || 0) / maxAmount) * 96)) + 'px'"></div>
                            </template>
                        </div>
                    </template>
                </div>
                <div class="d-flex justify-content-between text-muted-ui mt-2 tabular-nums" style="font-size: 0.68rem;">
                    <span x-text="activeSeries[0]?.label ?? ''"></span>
                    <span x-text="activeSeries[Math.floor(activeSeries.length / 2)]?.label ?? ''"></span>
                    <span x-text="activeSeries[activeSeries.length - 1]?.label ?? ''"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2x2 KPI Grid --}}
    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>This Month Usage</span>
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['current_month_usage'] }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-accent fw-medium tabular-nums">{{ number_format($analytics['current_month_collections']) }} collections</span>
                        <span class="text-muted-ui">${{ number_format((float) $setting->standard_collection_rate, 2) }}/col</span>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Gross Billed Revenue</span>
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['gross_billed'] }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-muted-ui tabular-nums">Avg/co: ${{ $analytics['avg_revenue_per_company'] }}</span>
                        <a href="{{ route('admin.billing.invoices.index') }}" class="text-muted-ui text-decoration-none">Invoices &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Cash Collected</span>
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div class="fs-3 fw-bold text-accent tabular-nums my-2">${{ $analytics['collected_cash'] }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="text-muted-ui tabular-nums">{{ $analytics['paid_count'] }} paid invoices</span>
                        <a href="{{ route('admin.billing.invoices.index', ['status' => 'paid']) }}" class="text-muted-ui text-decoration-none">View paid &#8599;</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="shadcn-card shadcn-card-interactive p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                        <span>Outstanding Receivables</span>
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                    <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ $analytics['outstanding_receivables'] }}</div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                        <span class="{{ $analytics['overdue_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted-ui' }} tabular-nums">{{ $analytics['overdue_count'] }} overdue</span>
                        <a href="{{ route('admin.billing.invoices.index', ['status' => 'overdue']) }}" class="text-muted-ui text-decoration-none">Review &#8599;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Quick Monthly Invoice Run + Billing Configuration Summary --}}
<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold text-navy">Quick Monthly Invoice Run</div>
                <a href="{{ route('admin.billing.invoices.index') }}" class="small text-muted-ui text-decoration-none">All invoices &#8599;</a>
            </div>
            <p class="text-muted-ui small mb-3">Generate or finalize month-end postpaid invoices for all active companies. Duplicate invoices are prevented.</p>
            <form method="POST" action="{{ route('admin.billing.generate-invoices') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-sm-7">
                    <label class="form-label small fw-medium text-navy">Billing Period</label>
                    <input type="month" name="billing_period" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ now()->subMonthNoOverflow()->format('Y-m') }}" required>
                </div>
                <div class="col-sm-5">
                    <button type="submit" class="btn shadcn-btn-dark btn-sm w-100">Generate Invoices</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-semibold text-navy">Active Pricing &amp; Policy</div>
                    <div class="text-muted-ui small">Global postpaid billing configuration</div>
                </div>
                <a href="{{ route('admin.billing.settings.index') }}" class="shadcn-btn-outline text-decoration-none">Edit Rules</a>
            </div>

            <div class="rounded-3 p-3" style="background: var(--ui-muted); border: 1px solid var(--ui-border);">
                <div class="row g-3 tabular-nums">
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Rate</div>
                            <div class="fs-5 fw-bold text-navy mt-1">${{ number_format((float) $setting->standard_collection_rate, 2) }}</div>
                            <div class="text-accent" style="font-size: 0.72rem;">{{ $setting->currency }} / collection</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Payment Due</div>
                            <div class="fs-5 fw-bold text-navy mt-1">{{ $setting->invoice_due_days }} days</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">From issue date</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Tax Rate</div>
                            <div class="fs-5 fw-bold text-navy mt-1">{{ number_format((float) $setting->tax_rate_percent, 2) }}%</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">Applied at billing</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-2 p-3 border h-100" style="border-color: var(--ui-border) !important;">
                            <div class="text-muted-ui small">Max Balance</div>
                            <div class="fs-5 fw-bold text-navy mt-1">{{ $setting->default_max_outstanding_balance !== null ? '$'.number_format((float) $setting->default_max_outstanding_balance, 0) : 'None' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">Global cap</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Recent Payments + Company Usage & Receivables Table --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="shadcn-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-semibold text-navy">Recent Payments</div>
                    <div class="text-muted-ui small">Latest recorded cash inflows</div>
                </div>
                <a href="{{ route('admin.billing.invoices.index', ['status' => 'paid']) }}" class="shadcn-btn-outline text-decoration-none py-1 px-2"><i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="d-grid gap-3 tabular-nums">
                @forelse ($recentPayments as $payment)
                    <div class="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom" style="border-color: var(--ui-border) !important;">
                        <div class="min-w-0">
                            <div class="fw-medium small text-navy text-truncate">{{ $payment->company?->name ?? 'Company' }}</div>
                            <div class="text-muted-ui" style="font-size: 0.72rem;">{{ $payment->payment_reference }} &middot; {{ $payment->payment_date?->format('M d, Y') }}</div>
                        </div>
                        <span class="fw-semibold small text-accent flex-shrink-0">+${{ number_format((float) $payment->amount, 2) }}</span>
                    </div>
                @empty
                    <div class="text-muted-ui small py-4 text-center">No payments recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="p-3 p-md-4 border-bottom" style="border-color: var(--ui-border) !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <div class="fw-semibold text-navy">Company Usage &amp; Receivables</div>
                        <div class="text-muted-ui small">Current billing cycle ({{ $currentPeriod }})</div>
                    </div>
                    <div class="btn-group btn-group-sm" style="background: var(--ui-muted); padding: 2px; border-radius: 7px;">
                        <a href="{{ route('admin.billing.index', request()->except('billing_status')) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ !request('billing_status') ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">All</a>
                        <a href="{{ route('admin.billing.index', array_merge(request()->all(), ['billing_status' => 'active'])) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('billing_status') === 'active' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">Active</a>
                        <a href="{{ route('admin.billing.index', array_merge(request()->all(), ['billing_status' => 'suspended'])) }}" class="btn btn-sm border-0 rounded-2 px-3 py-1 {{ request('billing_status') === 'suspended' ? 'bg-white shadow-sm fw-semibold text-navy' : 'text-muted-ui' }}" style="font-size: 0.76rem;">Suspended</a>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.billing.index') }}" class="row g-2 align-items-center">
                    @if (request('billing_status'))
                        <input type="hidden" name="billing_status" value="{{ request('billing_status') }}">
                    @endif
                    <div class="col-sm-9">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted-ui" style="border-color: var(--ui-border);"><i class="bi bi-search"></i></span>
                            <input type="text" name="company_q" class="form-control border-start-0 shadow-none" style="border-color: var(--ui-border);" value="{{ request('company_q') }}" placeholder="Filter companies by name...">
                        </div>
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn shadcn-btn-dark btn-sm flex-grow-1">Filter</button>
                        @if (request()->hasAny(['company_q', 'billing_status']))
                            <a href="{{ route('admin.billing.index') }}" class="btn shadcn-btn-outline btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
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
                            <th class="pe-4 py-2 fw-medium text-end">Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $comp)
                            @php $bStatus = $comp->billingSetting?->billing_status ?? 'active'; @endphp
                            <tr>
                                <td class="ps-4 py-3 fw-semibold text-navy">{{ $comp->name }}</td>
                                <td class="text-end">{{ number_format((int) ($comp->month_collections_count ?? 0)) }}</td>
                                <td class="text-end fw-medium text-navy">${{ number_format((float) ($comp->month_usage_sum ?? 0), 2) }}</td>
                                <td class="text-end">${{ number_format((float) ($comp->outstanding_sum ?? 0), 2) }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border" style="font-size: 0.72rem; border-color: var(--ui-border) !important;">
                                        <span class="rounded-circle" style="width: 6px; height: 6px; background: {{ $bStatus === 'active' ? '#27815C' : '#DC2626' }};"></span>
                                        <span>{{ ucfirst($bStatus) }}</span>
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('admin.billing.companies.show', $comp) }}" class="shadcn-btn-outline btn-sm py-0 px-2 text-decoration-none" style="font-size: 0.72rem;">Billing</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-ui py-5">No companies matched your filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function adminBillingChartState() {
    return {
        mode: 'daily',
        daily: @json($dailyTrend),
        monthly: @json($monthlyTrend),
        hovered: null,
        get activeSeries() {
            return this.mode === 'daily' ? this.daily : this.monthly;
        },
        get maxAmount() {
            const vals = this.activeSeries.map(d => Math.max(Number(d.usage || 0), Number(d.collected || 0)));
            return Math.max(...vals, 0.05);
        }
    };
}
</script>
@endsection
