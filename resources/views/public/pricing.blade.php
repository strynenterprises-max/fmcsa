@extends('layouts.public')
@section('title', 'Pricing — CARRIERNEX')
@section('content')
<div class="container py-5">
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-7">
            <div class="text-uppercase fw-semibold small mb-2" style="color: #27815C; letter-spacing: 0.08em;">Usage-Based Postpaid Pricing</div>
            <h1 class="display-5 fw-bold mb-3" style="color: #172536;">Pay only for what you collect.</h1>
            <p class="lead mb-3" style="color: #172536; font-weight: 600;">
                ${{ $rate }} {{ $billingSetting->currency }} per successful carrier collection.
            </p>
            <p class="text-muted mb-4">
                No monthly subscription. No upfront commitments. No charges for unsuccessful searches. Use CARRIERNEX whenever your business needs it. Your usage is tracked automatically, and you receive one transparent itemized invoice at the end of each calendar month (due within {{ $billingSetting->invoice_due_days }} days).
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn btn-lg text-white px-4" style="background: #172536;">Get Started Free</a>
                <a href="{{ route('login') }}" class="btn btn-lg btn-outline-secondary px-4">Sign In</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                        <span class="fw-bold" style="color: #172536;">Standard Collection Rate</span>
                        <span class="fs-3 fw-bold" style="color: #27815C;">${{ $rate }}</span>
                    </div>
                    <ul class="list-unstyled d-grid gap-2 small mb-0" style="color: #172536;">
                        <li><i class="bi bi-check2 text-success me-2"></i>Only charged on new successful SAFER collections</li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Invalid numbers &amp; no-match searches: <strong>$0.00</strong></li>
                        <li><i class="bi bi-check2 text-success me-2"></i>SAFER timeouts &amp; failed scrapes: <strong>$0.00</strong></li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Viewing saved profiles &amp; Excel exports: <strong>$0.00</strong></li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Optional monthly spending limits &amp; 80%/100% alerts</li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Itemized PDF invoice issued at month-end</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Example Usage Calculations --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3" style="color: #172536;">Example Monthly Usage Estimates</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-4">Monthly Successful Collections</th>
                                <th class="pe-4 text-end">Estimated Month-End Bill</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($examples as $ex)
                                <tr>
                                    <td class="ps-4">{{ number_format($ex['collections']) }} collections</td>
                                    <td class="pe-4 text-end fw-bold" style="color: #172536;">${{ $ex['estimate'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3" style="color: #172536;">What Counts as a Billable Collection?</div>
                <div class="card-body small d-grid gap-3">
                    <div>
                        <div class="fw-bold mb-1" style="color: #27815C;">Billable (${{ $rate }} once per carrier per cycle)</div>
                        <p class="text-muted mb-0">A valid USDOT or MC/MX search that successfully retrieves, parses, normalizes, and saves an FMCSA SAFER Company Snapshot to your workspace.</p>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color: #172536;">Always Free ($0.00)</div>
                        <p class="text-muted mb-0">Invalid carrier numbers, no-result searches, SAFER HTTP timeouts, parsing errors, duplicate search clicks, viewing saved carrier profiles, and exporting carrier spreadsheets.</p>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color: #172536;">Monthly Postpaid Billing</div>
                        <p class="text-muted mb-0">Usage is tracked in real time on your company ledger. At the end of each calendar month, an itemized invoice is generated with a {{ $billingSetting->invoice_due_days }}-day payment window.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Billing FAQ --}}
    <div class="card border shadow-sm">
        <div class="card-header bg-white fw-bold py-3" style="color: #172536;">Billing Frequently Asked Questions</div>
        <div class="card-body">
            <div class="row g-4 small">
                <div class="col-md-6">
                    <div class="fw-bold mb-1" style="color: #172536;">Is there a monthly subscription or minimum fee?</div>
                    <p class="text-muted mb-0">No. If your team collects zero new carriers in a month, your invoice is $0.00. You only pay ${{ $rate }} for each successful collection.</p>
                </div>
                <div class="col-md-6">
                    <div class="fw-bold mb-1" style="color: #172536;">Am I charged if a carrier is not found or SAFER times out?</div>
                    <p class="text-muted mb-0">Never. Failed, invalid, and no-match searches are completely free and never added to your billable usage ledger.</p>
                </div>
                <div class="col-md-6">
                    <div class="fw-bold mb-1" style="color: #172536;">Can I set a monthly spending cap for my team?</div>
                    <p class="text-muted mb-0">Yes. Company administrators can configure an optional monthly spending limit with automatic 80% and 100% alerts in Billing &amp; Usage.</p>
                </div>
                <div class="col-md-6">
                    <div class="fw-bold mb-1" style="color: #172536;">Am I charged again when viewing or exporting saved carriers?</div>
                    <p class="text-muted mb-0">No. Viewing previously collected profiles, adding notes, organizing lists, and exporting to Excel or CSV are free.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
