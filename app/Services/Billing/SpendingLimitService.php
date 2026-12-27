<?php

namespace App\Services\Billing;

use App\Models\BillingNotification;
use App\Models\BillingSetting;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\UsageRecord;

class SpendingLimitService
{
    public function canPerformBillableSearch(Company $company): array
    {
        $companySetting = $company->getOrCreateBillingSetting();

        if ($companySetting->isSuspended()) {
            return [
                'allowed' => false,
                'reason' => $companySetting->suspension_reason
                    ?: 'Billing access for this workspace is currently suspended. Please contact your administrator or settle overdue invoices.',
            ];
        }

        $globalSetting = BillingSetting::current();
        $rateMicro = Money::toMicro($globalSetting->standard_collection_rate);

        // Check max outstanding balance safeguard (company override or global default)
        $maxOutstanding = $companySetting->max_outstanding_balance ?? $globalSetting->default_max_outstanding_balance;
        if ($maxOutstanding !== null) {
            $outstandingMicro = Money::toMicro(
                (string) Invoice::where('company_id', $company->id)
                    ->whereIn('status', ['issued', 'partially_paid', 'overdue'])
                    ->sum('outstanding_balance')
            );

            if ($outstandingMicro > Money::toMicro($maxOutstanding)) {
                return [
                    'allowed' => false,
                    'reason' => 'Outstanding invoice balance ($'.Money::formatDecimal($outstandingMicro).') exceeds the account limit ($'.number_format((float) $maxOutstanding, 2).').',
                ];
            }
        }

        // Check optional monthly spending limit
        if ($companySetting->monthly_spending_limit !== null) {
            $limitMicro = Money::toMicro($companySetting->monthly_spending_limit);
            $period = now()->format('Y-m');
            $currentMicro = $this->currentPeriodMicro($company->id, $period);

            if ($limitMicro <= 0 || ($currentMicro + $rateMicro) > $limitMicro) {
                $this->notifyThresholdOnce(
                    $company,
                    'threshold_100',
                    $period,
                    'Monthly Spending Limit Reached (100%)',
                    'Your workspace has reached its configured monthly spending limit of '.Money::formatUsd($limitMicro).'. Increase your limit in Billing & Usage to continue collecting new carriers.'
                );

                return [
                    'allowed' => false,
                    'reason' => 'Monthly spending limit ('.Money::formatUsd($limitMicro).') reached. Increase your spending limit in Billing & Usage to continue.',
                ];
            }
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function evaluateThresholds(Company $company, string $period): void
    {
        $companySetting = $company->getOrCreateBillingSetting();
        if ($companySetting->monthly_spending_limit === null) {
            return;
        }

        $limitMicro = Money::toMicro($companySetting->monthly_spending_limit);
        if ($limitMicro <= 0) {
            return;
        }

        $currentMicro = $this->currentPeriodMicro($company->id, $period);
        $pct = ($currentMicro / $limitMicro) * 100;

        if ($companySetting->alert_threshold_100 && $pct >= 100) {
            $this->notifyThresholdOnce(
                $company,
                'threshold_100',
                $period,
                'Monthly Spending Limit Reached (100%)',
                'Your workspace has reached 100% of its monthly spending limit ('.Money::formatUsd($limitMicro).').'
            );
        } elseif ($companySetting->alert_threshold_80 && $pct >= 80) {
            $this->notifyThresholdOnce(
                $company,
                'threshold_80',
                $period,
                '80% of Monthly Spending Limit Reached',
                'Your workspace has used '.Money::formatUsd($currentMicro).' of its '.Money::formatUsd($limitMicro).' monthly spending limit.'
            );
        }
    }

    private function currentPeriodMicro(int $companyId, string $period): int
    {
        $sum = UsageRecord::where('company_id', $companyId)
            ->where('billing_period', $period)
            ->where('status', '!=', 'void')
            ->sum('total_amount');

        return Money::toMicro((string) $sum);
    }

    private function notifyThresholdOnce(Company $company, string $type, string $period, string $title, string $message): void
    {
        $exists = BillingNotification::where('company_id', $company->id)
            ->where('notification_type', $type)
            ->where('billing_period', $period)
            ->exists();

        if ($exists) {
            return;
        }

        BillingNotification::create([
            'company_id' => $company->id,
            'notification_type' => $type,
            'billing_period' => $period,
            'status' => 'sent',
            'title' => $title,
            'message' => $message,
            'sent_at' => now(),
        ]);
    }
}
