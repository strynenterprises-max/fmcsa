@extends('layouts.admin')
@section('title', 'Pricing & Terms')
@section('page_title', 'Pricing & Payment Terms')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h5 fw-bold text-navy mb-1">CARRIERNEX Pricing &amp; Payment Terms</h1>
        <p class="text-muted-ui small mb-0">Configure the per-collection rate, currency, invoice due window, and global risk safeguards.</p>
    </div>
    <a href="{{ route('admin.billing.index') }}" class="shadcn-btn-outline text-decoration-none">Billing Overview</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="shadcn-card p-4">
            <form method="POST" action="{{ route('admin.billing.settings.update') }}" class="d-grid gap-3">
                @csrf @method('PUT')
                <div>
                    <label class="form-label small fw-medium text-navy">Standard Rate Per Successful Collection</label>
                    <input type="number" step="0.00001" min="0" name="standard_collection_rate" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->standard_collection_rate }}" required>
                    <div class="text-muted-ui mt-1" style="font-size: 0.72rem;">Applies only to future billable collections. Historical usage and invoices remain immutable.</div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-medium text-navy">Currency</label>
                        <input type="text" maxlength="3" name="currency" class="form-control form-control-sm shadow-none text-uppercase" style="border-color: var(--ui-border);" value="{{ $setting->currency }}" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-medium text-navy">Payment Due Days</label>
                        <input type="number" min="1" max="90" name="invoice_due_days" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->invoice_due_days }}" required>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-medium text-navy">Tax Rate (%)</label>
                        <input type="number" step="0.01" min="0" max="50" name="tax_rate_percent" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->tax_rate_percent }}" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-medium text-navy">Global Max Outstanding Balance</label>
                        <input type="number" step="0.01" min="0" name="default_max_outstanding_balance" class="form-control form-control-sm shadow-none tabular-nums" style="border-color: var(--ui-border);" value="{{ $setting->default_max_outstanding_balance }}" placeholder="Optional">
                    </div>
                </div>

                <button type="submit" class="btn shadcn-btn-dark btn-sm">Save Pricing Configuration</button>
            </form>
        </div>
    </div>
</div>
@endsection
