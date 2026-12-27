@extends('layouts.admin')
@section('title', 'Pricing & Terms')
@section('page_title', 'Pricing & Payment Terms')
@section('content')

{{-- Page Title & Action Strip --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">CARRIERNEX Pricing &amp; Payment Terms</h1>
        <p class="text-muted-ui small mb-0">Configure the standard per-collection rate, currency, invoice due window, tax rate, and global risk caps.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-graph-up"></i>
            <span>Billing Overview</span>
        </a>
        <a href="{{ route('admin.billing.invoices.index') }}" class="shadcn-btn-outline text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-receipt"></i>
            <span>Invoices &amp; Payments</span>
        </a>
    </div>
</div>

{{-- 4-Card KPI Summary Strip --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Collection Rate</span>
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">${{ number_format((float) $setting->standard_collection_rate, 2) }}</div>
            <div class="text-accent fw-medium tabular-nums" style="font-size: 0.74rem;">Exact: ${{ $setting->standard_collection_rate }} {{ $setting->currency }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Payment Due Window</span>
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ $setting->invoice_due_days }} <span class="fs-6 fw-normal text-muted-ui">days</span></div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Calendar days from issue</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Tax Rate</span>
                <i class="bi bi-percent"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">{{ number_format((float) $setting->tax_rate_percent, 2) }}%</div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Applied on monthly invoices</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="shadcn-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center text-muted-ui small">
                <span>Global Max Balance</span>
                <i class="bi bi-shield-lock"></i>
            </div>
            <div class="fs-3 fw-bold text-navy tabular-nums my-2">
                {{ $setting->default_max_outstanding_balance !== null ? '$'.number_format((float) $setting->default_max_outstanding_balance, 0) : 'Unlimited' }}
            </div>
            <div class="text-muted-ui" style="font-size: 0.74rem;">Default account safeguard</div>
        </div>
    </div>
</div>

<div class="row g-4" x-data="billingSettingsPreview()">
    {{-- Left 7 Columns: Pricing & Policy Form --}}
    <div class="col-lg-7">
        <div class="shadcn-card overflow-hidden h-100">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <span class="fw-semibold text-navy">Postpaid Rate &amp; Terms Configuration</span>
                <span class="badge rounded-pill" style="background: var(--ui-accent-soft); color: var(--ui-accent); font-size: 0.68rem;">Future Collections Only</span>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('admin.billing.settings.update') }}" class="d-grid gap-3">
                    @csrf @method('PUT')

                    <div>
                        <label class="form-label small fw-medium text-navy">Standard Rate Per Successful Collection</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-muted-ui" style="border-color: var(--ui-border);">$</span>
                            <input type="number" step="0.00001" min="0" name="standard_collection_rate"
                                   x-model.number="rate"
                                   class="form-control shadow-none tabular-nums"
                                   style="border-color: var(--ui-border);" required>
                        </div>
                        <div class="text-muted-ui mt-1" style="font-size: 0.72rem;">
                            Applies only to new billable collections recorded after saving. Historical usage records and past invoices remain immutable.
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-medium text-navy">Currency (ISO 4217)</label>
                            <input type="text" maxlength="3" name="currency"
                                   class="form-control form-control-sm shadow-none text-uppercase"
                                   style="border-color: var(--ui-border);"
                                   value="{{ old('currency', $setting->currency) }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-medium text-navy">Invoice Payment Due (Days)</label>
                            <input type="number" min="1" max="90" name="invoice_due_days"
                                   class="form-control form-control-sm shadow-none tabular-nums"
                                   style="border-color: var(--ui-border);"
                                   value="{{ old('invoice_due_days', $setting->invoice_due_days) }}" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-medium text-navy">Tax Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="50" name="tax_rate_percent"
                                   x-model.number="tax"
                                   class="form-control form-control-sm shadow-none tabular-nums"
                                   style="border-color: var(--ui-border);" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-medium text-navy">Global Max Outstanding Balance (USD)</label>
                            <input type="number" step="0.01" min="0" name="default_max_outstanding_balance"
                                   class="form-control form-control-sm shadow-none tabular-nums"
                                   style="border-color: var(--ui-border);"
                                   value="{{ old('default_max_outstanding_balance', $setting->default_max_outstanding_balance) }}"
                                   placeholder="Leave blank for no global cap">
                        </div>
                    </div>

                    <div class="p-3 rounded-2 border small text-muted-ui" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                        <strong class="text-navy">Non-Billable Guarantee:</strong> Invalid searches, no-match lookups, SAFER timeouts, failed scrapes, and profile/export views always remain $0.00 regardless of rate changes.
                    </div>

                    <div class="d-flex justify-content-end pt-2">
                        <button type="submit" class="btn shadcn-btn-dark btn-sm px-4">Save Pricing Configuration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Right 5 Columns: Live Rate Simulator + Audit Trail --}}
    <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="shadcn-card overflow-hidden">
            <div class="px-4 py-3 border-bottom fw-semibold text-navy" style="border-color: var(--ui-border) !important;">
                Live Monthly Invoice Simulator
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small tabular-nums">
                    <thead style="background: var(--ui-muted); color: var(--ui-text-muted);">
                        <tr>
                            <th class="ps-4 py-2 fw-medium">Monthly Collections</th>
                            <th class="py-2 fw-medium text-end">Subtotal</th>
                            <th class="pe-4 py-2 fw-medium text-end">Est. Total (incl. tax)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="qty in [100, 500, 1000, 5000, 10000]" :key="qty">
                            <tr>
                                <td class="ps-4 py-2 text-navy fw-medium" x-text="qty.toLocaleString() + ' collections'"></td>
                                <td class="text-end text-muted-ui" x-text="'$' + (qty * (Number(rate) || 0)).toFixed(2)"></td>
                                <td class="pe-4 text-end fw-semibold text-navy" x-text="'$' + ((qty * (Number(rate) || 0)) * (1 + ((Number(tax) || 0) / 100))).toFixed(2)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="shadcn-card overflow-hidden">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--ui-border) !important;">
                <span class="fw-semibold text-navy">Recent Pricing Changes</span>
                <a href="{{ route('admin.audit-logs') }}" class="small text-muted-ui text-decoration-none">Audit Logs &#8599;</a>
            </div>
            <div class="p-3 p-md-4 d-flex flex-column gap-2 small tabular-nums">
                @forelse ($recentChanges as $log)
                    <div class="p-2 px-3 rounded-2 border" style="background: var(--ui-muted); border-color: var(--ui-border) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-navy">{{ $log->user?->name ?? 'Super Admin' }}</span>
                            <span class="text-muted-ui" style="font-size: 0.72rem;">{{ $log->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted-ui" style="font-size: 0.74rem;">
                            Rate: ${{ $log->new_values['standard_collection_rate'] ?? $setting->standard_collection_rate }} &middot;
                            Due: {{ $log->new_values['invoice_due_days'] ?? $setting->invoice_due_days }}d &middot;
                            Tax: {{ $log->new_values['tax_rate_percent'] ?? $setting->tax_rate_percent }}%
                        </div>
                    </div>
                @empty
                    <div class="text-muted-ui text-center py-3">No pricing changes recorded in audit log yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function billingSettingsPreview() {
    return {
        rate: {{ (float) old('standard_collection_rate', $setting->standard_collection_rate) }},
        tax: {{ (float) old('tax_rate_percent', $setting->tax_rate_percent) }}
    };
}
</script>
@endsection
