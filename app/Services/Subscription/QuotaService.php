<?php

namespace App\Services\Subscription;

use App\Models\Company;
use App\Models\PlatformSetting;

class QuotaService
{
    public function canPerformSearch(Company $company, bool $isRefresh = false): array
    {
        $subscription = $company->activeSubscription();
        if (! $subscription || ! $subscription->isValid()) {
            return ['allowed' => false, 'reason' => 'Your company subscription is inactive or expired. Please upgrade or renew your plan.'];
        }

        $activeJobs = $company->scrapingJobs()
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        $maxConcurrent = $company->effectiveMaxConcurrentJobs();
        if ($activeJobs >= $maxConcurrent) {
            return ['allowed' => false, 'reason' => "Concurrent scraping limit ({$maxConcurrent}) reached. Please wait for active jobs to finish."];
        }

        $requiresCredit = ! $isRefresh || PlatformSetting::getValue('charge_credit_on_refresh', true);
        if ($requiresCredit) {
            $usage = $company->currentMonthUsage();
            $limit = $company->effectiveMonthlySearchLimit();
            if ($usage->searches_count >= $limit) {
                return ['allowed' => false, 'reason' => "Monthly search quota ({$limit}) reached. Please upgrade your plan or contact support."];
            }
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canSaveCarrier(Company $company): array
    {
        $subscription = $company->activeSubscription();
        if (! $subscription || ! $subscription->isValid()) {
            return ['allowed' => false, 'reason' => 'Your company subscription is inactive or expired.'];
        }

        $savedCount = $company->companyCarriers()->where('is_saved', true)->count();
        $limit = $company->effectiveMaxSavedCarriers();

        if ($savedCount >= $limit) {
            return ['allowed' => false, 'reason' => "Saved carrier limit ({$limit}) reached. Upgrade your plan to save more carriers."];
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canAddUser(Company $company): array
    {
        $subscription = $company->activeSubscription();
        if (! $subscription || ! $subscription->isValid()) {
            return ['allowed' => false, 'reason' => 'Your company subscription is inactive or expired.'];
        }

        $userCount = $company->memberships()->where('is_active', true)->count();
        $limit = $company->effectiveMaxUsers();

        if ($userCount >= $limit) {
            return ['allowed' => false, 'reason' => "Team member limit ({$limit}) reached for your current plan."];
        }

        return ['allowed' => true, 'reason' => null];
    }

    public function canBulkExport(Company $company): bool
    {
        $subscription = $company->activeSubscription();
        if (! $subscription || ! $subscription->isValid()) {
            return false;
        }

        return (bool) $subscription->plan?->bulk_export_allowed;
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
