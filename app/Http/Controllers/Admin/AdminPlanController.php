<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::withCount('subscriptions')->orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['required', 'numeric', 'min:0'],
            'monthly_search_limit' => ['required', 'integer', 'min:1'],
            'max_users' => ['required', 'integer', 'min:1'],
            'max_saved_carriers' => ['required', 'integer', 'min:1'],
            'max_concurrent_jobs' => ['required', 'integer', 'min:1'],
            'history_days' => ['required', 'integer', 'min:1'],
            'trial_days' => ['required', 'integer', 'min:0'],
            'bulk_export_allowed' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(4));
        $validated['bulk_export_allowed'] = $request->boolean('bulk_export_allowed');
        $validated['is_active'] = true;

        Plan::create($validated);

        return back()->with('success', 'Plan created.');
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['required', 'numeric', 'min:0'],
            'monthly_search_limit' => ['required', 'integer', 'min:1'],
            'max_users' => ['required', 'integer', 'min:1'],
            'max_saved_carriers' => ['required', 'integer', 'min:1'],
            'max_concurrent_jobs' => ['required', 'integer', 'min:1'],
            'history_days' => ['required', 'integer', 'min:1'],
            'trial_days' => ['required', 'integer', 'min:0'],
            'bulk_export_allowed' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['bulk_export_allowed'] = $request->boolean('bulk_export_allowed');
        $validated['is_active'] = $request->boolean('is_active', true);

        $plan->update($validated);

        return back()->with('success', "Plan \"{$plan->name}\" updated.");
    }
}
