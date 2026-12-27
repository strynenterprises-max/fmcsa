<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #172536; font-size: 12px; margin: 28px; }
        .header { width: 100%; border-bottom: 2px solid #172536; padding-bottom: 14px; margin-bottom: 20px; }
        .header td { vertical-align: top; }
        .brand { font-size: 20px; font-weight: bold; color: #172536; }
        .brand span { color: #27815C; }
        .inv-title { font-size: 18px; font-weight: bold; text-align: right; color: #172536; }
        .muted { color: #526274; font-size: 11px; }
        .meta-table { width: 100%; margin-bottom: 22px; }
        .meta-table td { vertical-align: top; width: 50%; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background: #F3F5F6; color: #172536; text-align: left; padding: 8px 10px; border-bottom: 1px solid #E2E7EB; font-size: 11px; }
        .items-table td { padding: 9px 10px; border-bottom: 1px solid #E2E7EB; }
        .num { text-align: right; }
        .totals { width: 280px; margin-left: auto; border-collapse: collapse; }
        .totals td { padding: 5px 8px; }
        .totals .grand { font-weight: bold; font-size: 14px; border-top: 2px solid #172536; border-bottom: 2px solid #172536; background: #F3F5F6; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; background: #EAF5F0; color: #27815C; }
        .footer { margin-top: 32px; border-top: 1px solid #E2E7EB; padding-top: 12px; font-size: 10px; color: #526274; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="brand">CARRIER<span>NEX</span></div>
                <div class="muted">FMCSA SAFER Carrier Intelligence &amp; Data Platform</div>
                <div class="muted">Monthly Postpaid Usage Invoice</div>
            </td>
            <td>
                <div class="inv-title">INVOICE {{ $invoice->invoice_number }}</div>
                <div class="muted" style="text-align: right; margin-top: 4px;">
                    Status: <span class="badge">{{ str_replace('_', ' ', $invoice->status) }}</span>
                </div>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td>
                <div class="muted" style="text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Billed To</div>
                <div style="font-weight: bold; font-size: 13px;">{{ $invoice->company?->name ?? 'Customer' }}</div>
                @if ($invoice->company?->email)
                    <div class="muted">{{ $invoice->company->email }}</div>
                @endif
                @if ($invoice->company?->phone)
                    <div class="muted">{{ $invoice->company->phone }}</div>
                @endif
                @if ($invoice->company?->country)
                    <div class="muted">{{ $invoice->company->country }}</div>
                @endif
            </td>
            <td style="text-align: right;">
                <div><strong>Billing Period:</strong> {{ $invoice->period_start?->format('M d, Y') }} &ndash; {{ $invoice->period_end?->format('M d, Y') }}</div>
                <div><strong>Issue Date:</strong> {{ $invoice->issue_date?->format('M d, Y') ?? 'Draft' }}</div>
                <div><strong>Due Date:</strong> {{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</div>
                <div><strong>Currency:</strong> {{ $invoice->currency }}</div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="num">Collections</th>
                <th class="num">Unit Price</th>
                <th class="num">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="num">{{ number_format($item->quantity) }}</td>
                    <td class="num">${{ number_format((float) $item->unit_price, 4) }}</td>
                    <td class="num">${{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #526274;">No billable collections for this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal ({{ number_format($invoice->total_collections) }} collections)</td>
            <td class="num">${{ number_format((float) $invoice->subtotal, 2) }}</td>
        </tr>
        @if ((float) $invoice->tax_amount > 0)
            <tr>
                <td>Tax</td>
                <td class="num">${{ number_format((float) $invoice->tax_amount, 2) }}</td>
            </tr>
        @endif
        <tr>
            <td>Amount Paid</td>
            <td class="num">${{ number_format((float) $invoice->amount_paid, 2) }}</td>
        </tr>
        <tr class="grand">
            <td>Outstanding Balance</td>
            <td class="num">${{ number_format((float) $invoice->outstanding_balance, 2) }}</td>
        </tr>
    </table>

    @if ($invoice->payments->isNotEmpty())
        <div style="margin-top: 24px;">
            <div style="font-weight: bold; margin-bottom: 6px;">Recorded Payments</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Method</th>
                        <th class="num">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                            <td>{{ $payment->payment_reference }}</td>
                            <td style="text-transform: uppercase;">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="num">${{ number_format((float) $payment->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="footer">
        CARRIERNEX Monthly Postpaid Billing &middot; Payment due within {{ \App\Models\BillingSetting::current()->invoice_due_days }} calendar days of issue date. Failed, invalid, or duplicate profile views are never billed.
    </div>
</body>
</html>
