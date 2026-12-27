<?php

namespace App\Services\Billing;

use App\Models\AuditLog;
use App\Models\BillingNotification;
use App\Models\BillingSetting;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\UsageRecord;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function generateMonthlyInvoiceForCompany(
        Company $company,
        string $period,
        ?int $createdBy = null,
        bool $issueImmediately = true,
        bool $regenerateDraft = false
    ): ?Invoice {
        $periodDate = Carbon::createFromFormat('Y-m', $period);
        $periodStart = $periodDate->copy()->startOfMonth()->toDateString();
        $periodEnd = $periodDate->copy()->endOfMonth()->toDateString();

        return DB::transaction(function () use ($company, $period, $periodStart, $periodEnd, $createdBy, $issueImmediately, $regenerateDraft): ?Invoice {
            $existing = Invoice::where('company_id', $company->id)
                ->where('billing_period', $period)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                if (in_array($existing->status, ['issued', 'partially_paid', 'paid', 'overdue'], true)) {
                    return $existing;
                }

                if ($existing->status === 'draft' && ! $regenerateDraft) {
                    if ($issueImmediately) {
                        return $this->issueInvoice($existing, $createdBy);
                    }

                    return $existing;
                }
            }

            $records = UsageRecord::where('company_id', $company->id)
                ->where('billing_period', $period)
                ->where('status', 'unbilled')
                ->whereNull('invoice_id')
                ->lockForUpdate()
                ->get();

            if ($records->isEmpty() && ! ($existing && $existing->status === 'draft')) {
                return null;
            }

            $setting = BillingSetting::current();

            // Group by historical unit_price so price changes mid-month are itemized accurately
            $grouped = $records->groupBy(fn (UsageRecord $r) => (string) $r->unit_price);

            $subtotalMicro = 0;
            $totalCollections = 0;
            $itemsPayload = [];

            foreach ($grouped as $unitPrice => $group) {
                $qty = (int) $group->sum('quantity');
                $unitMicro = Money::toMicro((string) $unitPrice);
                $lineMicro = $qty * $unitMicro;
                $subtotalMicro += $lineMicro;
                $totalCollections += $qty;

                $itemsPayload[] = [
                    'description' => "SAFER Carrier Collection ({$period}) @ ".Money::formatUsd($unitMicro, 2).'/collection',
                    'quantity' => $qty,
                    'unit_price' => Money::formatDecimal($unitMicro, 5),
                    'line_total' => Money::formatDecimal($lineMicro, 2),
                ];
            }

            // Round subtotal to cents cleanly
            $subtotalCents = Money::toCents($subtotalMicro);
            $subtotalMicroRounded = Money::centsToMicro($subtotalCents);
            $taxPct = (float) $setting->tax_rate_percent;
            $taxCents = $taxPct > 0 ? (int) round($subtotalCents * ($taxPct / 100)) : 0;
            $totalCents = $subtotalCents + $taxCents;

            $subtotalStr = Money::formatDecimal($subtotalMicroRounded, 2);
            $taxStr = Money::formatDecimal(Money::centsToMicro($taxCents), 2);
            $totalStr = Money::formatDecimal(Money::centsToMicro($totalCents), 2);

            $issueDate = now()->toDateString();
            $dueDate = now()->addDays(max(1, (int) $setting->invoice_due_days))->toDateString();

            if ($existing && $existing->status === 'draft') {
                $existing->items()->delete();
                $existing->update([
                    'total_collections' => $totalCollections,
                    'subtotal' => $subtotalStr,
                    'tax_amount' => $taxStr,
                    'total_amount' => $totalStr,
                    'outstanding_balance' => $totalStr,
                    'currency' => $setting->currency,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                ]);
                $invoice = $existing;
            } else {
                $invoice = Invoice::create([
                    'company_id' => $company->id,
                    'invoice_number' => $this->nextInvoiceNumber($period, $company->id),
                    'billing_period' => $period,
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                    'total_collections' => $totalCollections,
                    'subtotal' => $subtotalStr,
                    'tax_amount' => $taxStr,
                    'total_amount' => $totalStr,
                    'amount_paid' => '0.00',
                    'outstanding_balance' => $totalStr,
                    'currency' => $setting->currency,
                    'status' => 'draft',
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'created_by' => $createdBy,
                ]);
            }

            foreach ($itemsPayload as $item) {
                InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
            }

            if ($records->isNotEmpty()) {
                UsageRecord::whereIn('id', $records->pluck('id'))
                    ->update([
                        'invoice_id' => $invoice->id,
                        'status' => 'invoiced',
                    ]);
            }

            if ($issueImmediately) {
                $invoice = $this->issueInvoice($invoice, $createdBy);
            }

            AuditLog::record('billing.invoice_generated', $createdBy, $company->id, $invoice, null, [
                'invoice_number' => $invoice->invoice_number,
                'billing_period' => $period,
                'total_collections' => $totalCollections,
                'total_amount' => $totalStr,
                'status' => $invoice->status,
            ]);

            return $invoice->fresh(['items', 'company']);
        });
    }

    public function issueInvoice(Invoice $invoice, ?int $actorId = null): Invoice
    {
        if ($invoice->status !== 'draft') {
            return $invoice;
        }

        $setting = BillingSetting::current();
        $issueDate = now()->toDateString();
        $dueDate = now()->addDays(max(1, (int) $setting->invoice_due_days))->toDateString();

        $invoice->update([
            'status' => (float) $invoice->total_amount <= 0 ? 'paid' : 'issued',
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'issued_at' => now(),
            'paid_at' => (float) $invoice->total_amount <= 0 ? now() : null,
        ]);

        $alreadyNotified = BillingNotification::where('company_id', $invoice->company_id)
            ->where('invoice_id', $invoice->id)
            ->where('notification_type', 'invoice_issued')
            ->exists();

        if (! $alreadyNotified) {
            BillingNotification::create([
                'company_id' => $invoice->company_id,
                'invoice_id' => $invoice->id,
                'notification_type' => 'invoice_issued',
                'billing_period' => $invoice->billing_period,
                'status' => 'sent',
                'title' => "Invoice {$invoice->invoice_number} Issued",
                'message' => "Your monthly usage invoice for {$invoice->billing_period} ({$invoice->total_collections} collections, \${$invoice->total_amount}) has been issued. Payment is due by {$dueDate}.",
                'sent_at' => now(),
            ]);
        }

        AuditLog::record('billing.invoice_issued', $actorId, $invoice->company_id, $invoice);

        return $invoice->fresh();
    }

    public function generateMonthlyInvoicesForPeriod(string $period, ?int $createdBy = null, bool $issueImmediately = true): array
    {
        $companyIds = UsageRecord::where('billing_period', $period)
            ->where('status', 'unbilled')
            ->distinct()
            ->pluck('company_id');

        $generated = [];
        foreach ($companyIds as $companyId) {
            $company = Company::find($companyId);
            if (! $company) {
                continue;
            }
            $inv = $this->generateMonthlyInvoiceForCompany($company, $period, $createdBy, $issueImmediately);
            if ($inv) {
                $generated[] = $inv;
            }
        }

        return $generated;
    }

    public function markOverdueInvoices(): int
    {
        $overdue = Invoice::whereIn('status', ['issued', 'partially_paid'])
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('outstanding_balance', '>', 0)
            ->get();

        $count = 0;
        foreach ($overdue as $invoice) {
            $invoice->update(['status' => 'overdue']);
            $count++;

            $exists = BillingNotification::where('company_id', $invoice->company_id)
                ->where('invoice_id', $invoice->id)
                ->where('notification_type', 'invoice_overdue')
                ->exists();

            if (! $exists) {
                BillingNotification::create([
                    'company_id' => $invoice->company_id,
                    'invoice_id' => $invoice->id,
                    'notification_type' => 'invoice_overdue',
                    'billing_period' => $invoice->billing_period,
                    'status' => 'sent',
                    'title' => "Invoice {$invoice->invoice_number} Overdue",
                    'message' => "Invoice {$invoice->invoice_number} with an outstanding balance of \${$invoice->outstanding_balance} is past due.",
                    'sent_at' => now(),
                ]);
            }
        }

        return $count;
    }

    private function nextInvoiceNumber(string $period, int $companyId): string
    {
        $ym = str_replace('-', '', $period);

        return sprintf('CNX-%s-%04d', $ym, $companyId);
    }
}
