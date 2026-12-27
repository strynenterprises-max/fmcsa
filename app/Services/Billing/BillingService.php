<?php

namespace App\Services\Billing;

use App\Models\BillingSetting;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\ScrapingJob;
use App\Models\UsageRecord;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function __construct(
        protected SpendingLimitService $spendingLimitService,
    ) {}

    /**
     * Record an idempotent billable usage entry for a successfully completed carrier collection.
     *
     * Guarantees:
     * - Never double-bills on queue retries (same collection_job_id).
     * - Never double-bills on duplicate/concurrent searches for the same carrier in the same period.
     * - Stores historical unit_price at the moment of collection.
     */
    public function recordBillableCollection(ScrapingJob $job, Carrier $carrier): ?UsageRecord
    {
        if ($job->status !== 'completed') {
            return null;
        }

        $period = ($job->completed_at ?? now())->format('Y-m');
        $idempotencyKey = $job->is_refresh
            ? "refresh_job:{$job->id}"
            : "collection:{$job->company_id}:{$carrier->id}:{$period}";

        return DB::transaction(function () use ($job, $carrier, $period, $idempotencyKey): ?UsageRecord {
            // Lock existing job or period record check
            $existingByJob = UsageRecord::where('collection_job_id', $job->id)->first();
            if ($existingByJob) {
                return $existingByJob;
            }

            $existingByKey = UsageRecord::where('idempotency_key', $idempotencyKey)->first();
            if ($existingByKey) {
                return $existingByKey;
            }

            $setting = BillingSetting::current();
            $rateMicro = Money::toMicro($setting->standard_collection_rate);
            $quantity = 1;
            $totalMicro = $rateMicro * $quantity;

            try {
                $record = UsageRecord::create([
                    'company_id' => $job->company_id,
                    'user_id' => $job->user_id,
                    'carrier_id' => $carrier->id,
                    'collection_job_id' => $job->id,
                    'usage_type' => $job->is_refresh ? 'carrier_refresh' : 'carrier_collection',
                    'quantity' => $quantity,
                    'unit_price' => Money::formatDecimal($rateMicro, 5),
                    'total_amount' => Money::formatDecimal($totalMicro, 5),
                    'currency' => $setting->currency,
                    'billing_period' => $period,
                    'idempotency_key' => $idempotencyKey,
                    'status' => 'unbilled',
                ]);
            } catch (UniqueConstraintViolationException) {
                return UsageRecord::where('idempotency_key', $idempotencyKey)->first();
            }

            if ($job->company) {
                $this->spendingLimitService->evaluateThresholds($job->company, $period);
            }

            return $record;
        });
    }

    public function currentMonthSummary(Company $company, ?string $period = null): array
    {
        $period ??= now()->format('Y-m');
        $setting = BillingSetting::current();
        $companySetting = $company->getOrCreateBillingSetting();

        $records = UsageRecord::where('company_id', $company->id)
            ->where('billing_period', $period)
            ->where('status', '!=', 'void')
            ->get(['quantity', 'total_amount']);

        $collectionsCount = (int) $records->sum('quantity');
        $subtotalMicro = 0;
        foreach ($records as $r) {
            $subtotalMicro += Money::toMicro((string) $r->total_amount);
        }

        $taxPct = (float) $setting->tax_rate_percent;
        $taxMicro = $taxPct > 0 ? (int) round($subtotalMicro * ($taxPct / 100)) : 0;
        $estimatedTotalMicro = $subtotalMicro + $taxMicro;

        $outstandingMicro = Money::toMicro(
            (string) Invoice::where('company_id', $company->id)
                ->whereIn('status', ['issued', 'partially_paid', 'overdue'])
                ->sum('outstanding_balance')
        );

        $overdueCount = Invoice::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('status', 'overdue')
                    ->orWhere(function ($q2) {
                        $q2->whereIn('status', ['issued', 'partially_paid'])
                            ->whereDate('due_date', '<', now()->toDateString())
                            ->where('outstanding_balance', '>', 0);
                    });
            })
            ->count();

        $periodDate = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        $rateMicro = Money::toMicro($setting->standard_collection_rate);

        $limitMicro = $companySetting->monthly_spending_limit !== null
            ? Money::toMicro($companySetting->monthly_spending_limit)
            : null;
        $limitPercent = ($limitMicro && $limitMicro > 0)
            ? min(100, round(($subtotalMicro / $limitMicro) * 100, 1))
            : null;

        return [
            'billing_period' => $period,
            'billing_cycle_label' => $periodDate->format('F Y'),
            'next_invoice_date' => $periodDate->copy()->endOfMonth()->format('M d, Y'),
            'collections_count' => $collectionsCount,
            'rate_per_collection' => Money::formatDecimal($rateMicro, 2),
            'rate_per_collection_exact' => Money::formatDecimal($rateMicro, 5),
            'currency' => $setting->currency,
            'accumulated_charges' => Money::formatDecimal($subtotalMicro, 2),
            'estimated_tax' => Money::formatDecimal($taxMicro, 2),
            'estimated_month_end_invoice' => Money::formatDecimal($estimatedTotalMicro, 2),
            'outstanding_balance' => Money::formatDecimal($outstandingMicro, 2),
            'overdue_count' => $overdueCount,
            'spending_limit' => $limitMicro !== null ? Money::formatDecimal($limitMicro, 2) : null,
            'spending_limit_percent' => $limitPercent,
            'billing_status' => $companySetting->billing_status,
            'payment_status' => $overdueCount > 0 ? 'Overdue' : ($outstandingMicro > 0 ? 'Balance Due' : 'Current'),
        ];
    }
}
