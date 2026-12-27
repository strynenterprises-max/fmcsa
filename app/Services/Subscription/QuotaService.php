<?php

namespace App\Services\Subscription;

use App\Models\Company;
use App\Models\PlatformSetting;
use App\Services\Billing\SpendingLimitService;

class QuotaService
{
    public function __construct(
        protected SpendingLimitService $spendingLimitService,
    ) {}

    public function canPerformSearch(Company $company, bool $isRefresh = false): array
    {
        if ($company->isSuspended()) {
            return ['allowed' => false, 'reason' => 'Your company workspace is suspended.'];
        }

        $billingCheck = $this->spendingLimitService->canPerformBillableSearch($company);
        if (! $billingCheck['allowed']) {
            return $billingCheck;
        }

        $activeJobs = $company->scrapingJobs()
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        $maxConcurrent = $company->effectiveMaxConcurrentJobs();
        if ($activeJobs >= $maxConcurrent) {
            return ['allowed' => false, 'reason' => "Concurrent scraping limit ({$maxConcurrent}) reached. Please wait for active jobs to finish."];
        }

        // Respect explicit Super Admin per-company monthly search override if configured
        if ($company->max_monthly_searches_override !== null) {
            $requiresCredit = ! $isRefresh || PlatformSetting::getValue('charge_credit_on_refresh', true);
            if ($requiresCredit) {
                $usage = $company->currentMonthUsage();
                $limit = (int) $company->max_monthly_searches_override;
                if ($usage->searches_count >= $limit) {
                    return ['allowed' => false, 'reason' => "Monthly search limit ({$limit}) reached. Contact support to adjust your account limit."];
                }
            }
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canSaveCarrier(Company $company): array
    {
        if ($company->isSuspended()) {
            return ['allowed' => false, 'reason' => 'Your company workspace is suspended.'];
        }

        $savedCount = $company->companyCarriers()->where('is_saved', true)->count();
        $limit = $company->effectiveMaxSavedCarriers();

        if ($limit > 0 && $savedCount >= $limit) {
            return ['allowed' => false, 'reason' => "Saved carrier limit ({$limit}) reached."];
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canAddUser(Company $company): array
    {
        if ($company->isSuspended()) {
            return ['allowed' => false, 'reason' => 'Your company workspace is suspended.'];
        }

        $userCount = $company->memberships()->where('is_active', true)->count();
        $limit = $company->effectiveMaxUsers();

        if ($limit > 0 && $userCount >= $limit) {
            return ['allowed' => false, 'reason' => "Team member limit ({$limit}) reached."];
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canBulkExport(Company $company): bool
    {
        if ($company->isSuspended()) {
            return false;
        }

        $subscription = $company->activeSubscription();
        if ($subscription && $subscription->plan) {
            return (bool) $subscription->plan->bulk_export_allowed;
        }

        return true;
    }

    public function recordSearchAttempt(Company $company, bool $success, bool $isRefresh = false): void
    {
        $usage = $company->currentMonthUsage();
        $chargeOnFailed = PlatformSetting::getValue('charge_credit_on_failed', false);
        $chargeOnRefresh = PlatformSetting::getValue('charge_credit_on_refresh', true);

        $shouldCharge = $success
            ? (! $isRefresh || $chargeOnRefresh)
            : ($chargeOnFailed && (! $isRefresh || $chargeOnRefresh));

        if ($shouldCharge) {
            $usage->increment('searches_count');
        }

        if ($isRefresh) {
            $usage->increment('refreshes_count');
        }

        if ($success) {
            $usage->increment('successful_collections');
        } else {
            $usage->increment('failed_collections');
        }
    }

    public function recordExport(Company $company): void
    {
        $company->currentMonthUsage()->increment('exports_count');
    }
}
