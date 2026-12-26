<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Plan;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $subscription = $company->activeSubscription();
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $invoices = $company->invoices()->latest()->limit(20)->get();
        $usage = $company->currentMonthUsage();

        return view('company.subscription.index', compact('company', 'subscription', 'plans', 'invoices', 'usage'));
    }

    public function changePlan(Request $request, SubscriptionService $subscriptionService): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_cycle' => ['required', 'in:monthly,annual'],
        ]);

        $plan = Plan::where('id', $validated['plan_id'])->where('is_active', true)->firstOrFail();

        $subscriptionService->changePlan(
            $company,
            $plan,
            $validated['billing_cycle'],
            'active',
            $request->user()->id,
            'Self-service plan change'
        );

        return back()->with('success', "Subscription updated to {$plan->name} ({$validated['billing_cycle']}).");
    }
}
