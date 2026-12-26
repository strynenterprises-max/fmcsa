<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Plan;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminCompanyController extends Controller
{
    public function index(Request $request): View
    {
        $query = Company::with(['owner', 'latestSubscription.plan'])
            ->withCount(['memberships', 'scrapingJobs']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($subStatus = $request->query('subscription_status')) {
            $query->whereHas('latestSubscription', fn ($q) => $q->where('status', $subStatus));
        }

        $companies = $query->latest()->paginate(20)->withQueryString();

        $companyStats = [
            'total' => Company::count(),
            'active' => Company::where('status', 'active')->count(),
            'suspended' => Company::where('status', 'suspended')->count(),
            'pending' => Company::where('status', 'pending_approval')->count(),
        ];

        return view('admin.companies.index', compact('companies', 'companyStats'));
    }

    public function export(): StreamedResponse
    {
        $fileName = 'saferintel-companies-' . now()->format('Ymd-His') . '.csv';
        $companies = Company::with(['owner', 'latestSubscription.plan'])->withCount(['memberships', 'scrapingJobs'])->latest()->get();

        return response()->streamDownload(function () use ($companies) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Company Name', 'Slug', 'Owner Email', 'Plan', 'Sub Status', 'Workspace Status', 'Users', 'Searches', 'Last Activity', 'Created At']);

            foreach ($companies as $comp) {
                fputcsv($handle, [
                    $comp->id,
                    $comp->name,
                    $comp->slug,
                    $comp->owner?->email ?? 'N/A',
                    $comp->latestSubscription?->plan?->name ?? 'None',
                    $comp->latestSubscription?->status ?? 'none',
                    $comp->status,
                    $comp->memberships_count,
                    $comp->scraping_jobs_count,
                    $comp->last_activity_at?->toDateTimeString() ?? 'Never',
                    $comp->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function show(Company $company): View
    {
        $company->load(['owner', 'memberships.user', 'latestSubscription.plan']);
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $usage = $company->currentMonthUsage();
        $savedCarriersCount = $company->companyCarriers()->where('is_saved', true)->count();
        $successfulSearches = $company->scrapingJobs()->where('status', 'completed')->count();
        $failedSearches = $company->scrapingJobs()->where('status', 'failed')->count();
        $totalExports = $company->exportJobs()->where('status', 'completed')->count();
        $recentJobs = $company->scrapingJobs()->with('carrier')->latest()->limit(15)->get();
        $savedCarriers = $company->savedCarriers()->wherePivot('is_saved', true)->latest('company_carriers.updated_at')->limit(15)->get();

        return view('admin.companies.show', compact(
            'company',
            'plans',
            'usage',
            'savedCarriersCount',
            'successfulSearches',
            'failedSearches',
            'totalExports',
            'recentJobs',
            'savedCarriers'
        ));
    }

    public function suspend(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'suspension_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $company->update([
            'status' => 'suspended',
            'suspended_at' => now(),
            'suspension_reason' => $validated['suspension_reason'] ?? 'Suspended by platform administrator.',
        ]);

        AuditLog::record('admin.company_suspended', $request->user()->id, $company->id, $company);

        return back()->with('success', "Company \"{$company->name}\" has been suspended.");
    }

    public function activate(Request $request, Company $company): RedirectResponse
    {
        $company->update([
            'status' => 'active',
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        AuditLog::record('admin.company_activated', $request->user()->id, $company->id, $company);

        return back()->with('success', "Company \"{$company->name}\" is now active.");
    }

    public function updateLimits(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'max_monthly_searches_override' => ['nullable', 'integer', 'min:0'],
            'max_users_override' => ['nullable', 'integer', 'min:1'],
            'max_saved_carriers_override' => ['nullable', 'integer', 'min:0'],
            'max_concurrent_jobs_override' => ['nullable', 'integer', 'min:1'],
        ]);

        $company->update($validated);
        AuditLog::record('admin.company_limits_updated', $request->user()->id, $company->id, $company, null, $validated);

        return back()->with('success', 'Company usage limit overrides saved.');
    }

    public function changePlan(Request $request, Company $company, SubscriptionService $subscriptionService): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_cycle' => ['required', 'in:monthly,annual'],
            'status' => ['required', 'in:trialing,active,grace_period,cancelled,expired'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        $subscriptionService->changePlan(
            $company,
            $plan,
            $validated['billing_cycle'],
            $validated['status'],
            $request->user()->id,
            'Assigned by Super Admin'
        );

        return back()->with('success', "Company plan updated to {$plan->name}.");
    }

    public function destroy(Request $request, Company $company): RedirectResponse
    {
        AuditLog::record('admin.company_deleted', $request->user()->id, $company->id, $company);
        $company->delete();

        return redirect()->route('admin.companies.index')->with('success', 'Company deleted.');
    }
}
