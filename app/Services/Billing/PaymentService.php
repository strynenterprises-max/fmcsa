<?php

namespace App\Services\Billing;

use App\Models\AuditLog;
use App\Models\BillingAdjustment;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function recordPayment(Invoice $invoice, array $data, ?int $recordedBy = null): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $recordedBy): Payment {
            $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($lockedInvoice->status === 'void') {
                throw new \RuntimeException('Cannot record payment against a voided invoice.');
            }

            if ($lockedInvoice->status === 'paid') {
                throw new \RuntimeException('This invoice is already paid in full.');
            }

            $amountMicro = Money::toMicro((string) $data['amount']);
            if ($amountMicro <= 0) {
                throw new \InvalidArgumentException('Payment amount must be greater than zero.');
            }

            $payment = Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'company_id' => $lockedInvoice->company_id,
                'payment_reference' => $data['payment_reference'],
                'amount' => Money::formatDecimal($amountMicro, 2),
                'currency' => $lockedInvoice->currency,
                'payment_method' => $data['payment_method'] ?? 'manual',
                'status' => 'completed',
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $recordedBy,
            ]);

            $this->recalculateInvoiceBalance($lockedInvoice);

            AuditLog::record('billing.payment_recorded', $recordedBy, $lockedInvoice->company_id, $payment, null, [
                'invoice_id' => $lockedInvoice->id,
                'invoice_number' => $lockedInvoice->invoice_number,
                'amount' => $payment->amount,
                'payment_reference' => $payment->payment_reference,
                'payment_method' => $payment->payment_method,
            ]);

            return $payment;
        });
    }

    public function recordAdjustment(Company $company, array $data, ?int $createdBy = null): BillingAdjustment
    {
        return DB::transaction(function () use ($company, $data, $createdBy): BillingAdjustment {
            $amountMicro = Money::toMicro((string) $data['amount']);
            if ($amountMicro <= 0) {
                throw new \InvalidArgumentException('Adjustment amount must be greater than zero.');
            }

            $invoice = null;
            if (! empty($data['invoice_id'])) {
                $invoice = Invoice::where('id', $data['invoice_id'])
                    ->where('company_id', $company->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $adjustment = BillingAdjustment::create([
                'company_id' => $company->id,
                'invoice_id' => $invoice?->id,
                'adjustment_type' => $data['adjustment_type'],
                'amount' => Money::formatDecimal($amountMicro, 2),
                'reason' => $data['reason'],
                'created_by' => $createdBy,
            ]);

            if ($invoice) {
                $this->recalculateInvoiceBalance($invoice);
            }

            AuditLog::record('billing.adjustment_recorded', $createdBy, $company->id, $adjustment, null, [
                'type' => $adjustment->adjustment_type,
                'amount' => $adjustment->amount,
                'invoice_id' => $invoice?->id,
                'reason' => $adjustment->reason,
            ]);

            return $adjustment;
        });
    }

    public function recalculateInvoiceBalance(Invoice $invoice): Invoice
    {
        $totalMicro = Money::toMicro((string) $invoice->total_amount);

        $paidMicro = Money::toMicro(
            (string) Payment::where('invoice_id', $invoice->id)
                ->where('status', 'completed')
                ->sum('amount')
        );

        $creditMicro = Money::toMicro(
            (string) BillingAdjustment::where('invoice_id', $invoice->id)
                ->whereIn('adjustment_type', ['credit', 'refund'])
                ->sum('amount')
        );

        $debitMicro = Money::toMicro(
            (string) BillingAdjustment::where('invoice_id', $invoice->id)
                ->where('adjustment_type', 'debit')
                ->sum('amount')
        );

        $effectiveTotalMicro = max(0, $totalMicro + $debitMicro - $creditMicro);
        $outstandingMicro = max(0, $effectiveTotalMicro - $paidMicro);

        $status = $invoice->status;
        if ($status !== 'void' && $status !== 'draft') {
            if ($outstandingMicro === 0) {
                $status = 'paid';
            } elseif ($paidMicro > 0) {
                $status = 'partially_paid';
            } elseif ($invoice->due_date && $invoice->due_date->isPast()) {
                $status = 'overdue';
            } else {
                $status = 'issued';
            }
        }

        $invoice->update([
            'amount_paid' => Money::formatDecimal($paidMicro, 2),
            'outstanding_balance' => Money::formatDecimal($outstandingMicro, 2),
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($invoice->paid_at ?? now()) : null,
        ]);

        return $invoice->fresh();
    }
}
