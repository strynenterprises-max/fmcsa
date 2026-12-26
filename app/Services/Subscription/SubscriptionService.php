<?php

namespace App\Services\Subscription;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Plan;
use App\Models\PlatformSetting;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function assignDefaultTrial(Company $company, ?Plan $plan = null): Subscription
    {
        if (! $plan) {
            $defaultSlug = PlatformSetting::getValue('default_trial_plan_slug', 'starter');
            $plan = Plan::where('slug', $defaultSlug)->where('is_active', true)->first()
                ?? Plan::where('is_active', true)->orderBy('sort_order')->firstOrFail();
        }

        $trialDays = max(0, (int) $plan->trial_days);

        return Subscription::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'status' => $trialDays > 0 ? 'trialing' : 'active',
            'billing_cycle' => 'monthly',
            'trial_ends_at' => $trialDays > 0 ? now()->addDays($trialDays) : null,
            'starts_at' => now(),
            'ends_at' => $trialDays > 0 ? now()->addDays($trialDays) : now()->addMonth(),
        ]);
    }

    public function changePlan(Company $company, Plan $plan, string $billingCycle = 'monthly', string $status = 'active', ?int $assignedBy = null, ?string $notes = null): Subscription
    {
        $company->subscriptions()
            ->whereIn('status', ['trialing', 'active', 'grace_period'])
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        $endsAt = $billingCycle === 'annual' ? now()->addYear() : now()->addMonth();

        $subscription = Subscription::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'status' => $status,
            'billing_cycle' => $billingCycle,
            'starts_at' => now(),
            'ends_at' => $endsAt,
            'trial_ends_at' => $status === 'trialing' ? now()->addDays($plan->trial_days) : null,
            'assigned_by' => $assignedBy,
            'notes' => $notes,
        ]);

        if ($status === 'active') {
            $amount = $billingCycle === 'annual' ? $plan->annual_price : $plan->monthly_price;
            SubscriptionInvoice::create([
                'subscription_id' => $subscription->id,
                'company_id' => $company->id,
                'invoice_number' => 'INV-'.strtoupper(Str::random(8)),
                'amount' => $amount,
                'currency' => 'USD',
                'status' => 'paid',
                'billing_period_start' => now()->toDateString(),
                'billing_period_end' => $endsAt->toDateString(),
                'paid_at' => now(),
                'notes' => "Plan: {$plan->name} ({$billingCycle})",
            ]);
        }

        AuditLog::record('subscription.changed', $assignedBy, $company->id, $subscription, null, [
            'plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'status' => $status,
            'billing_cycle' => $billingCycle,
        ]);

        return $subscription;
    }
}
