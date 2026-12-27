<?php

namespace App\Http\Controllers\Carrier;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessCarrierSearchJob;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\CompanyCarrier;
use App\Models\ScrapingJob;
use App\Services\Safer\CarrierSearch;
use App\Services\Safer\SaferRequestManager;
use App\Services\Subscription\QuotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierSearchController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $usage = $company->currentMonthUsage();
        $recentJobs = $company->scrapingJobs()->with('carrier')->latest()->limit(10)->get();
        $savedCarriersCount = $company->companyCarriers()->where('is_saved', true)->count();
        $activeQueueCount = $company->scrapingJobs()->whereIn('status', ['pending', 'processing'])->count();

        return view('carrier.search', compact('company', 'usage', 'recentJobs', 'savedCarriersCount', 'activeQueueCount'));
    }

    public function search(
        Request $request,
        QuotaService $quotaService,
        CarrierSearch $carrierSearch,
        SaferRequestManager $requestManager
    ): RedirectResponse {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'search_type' => ['required', 'in:usdot,mc_mx'],
            'search_query' => ['required', 'string', 'max:50'],
            'async' => ['nullable', 'boolean'],
        ]);

        try {
            $normalized = $carrierSearch->normalizeQuery($validated['search_type'], $validated['search_query']);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['search_query' => $e->getMessage()]);
        }

        $quota = $quotaService->canPerformSearch($company, false);
        if (! $quota['allowed']) {
            return back()->withInput()->with('error', $quota['reason']);
        }

        $job = ScrapingJob::create([
            'company_id' => $company->id,
            'user_id' => $request->user()->id,
            'search_type' => $validated['search_type'],
            'search_query' => $normalized,
            'is_refresh' => false,
            'status' => 'pending',
        ]);

        if ($request->boolean('async')) {
            ProcessCarrierSearchJob::dispatch($job);

            return redirect()->route('company.scraping-history')
                ->with('success', "Search job #{$job->id} queued for {$validated['search_type']} {$normalized}.");
        }

        $completed = $requestManager->execute($job);

        if ($completed->status === 'completed' && $completed->carrier) {
            CompanyCarrier::firstOrCreate(
                ['company_id' => $company->id, 'carrier_id' => $completed->carrier->id],
                ['saved_by' => $request->user()->id, 'is_saved' => false, 'last_viewed_at' => now()]
            );

            return redirect()->route('company.carriers.show', $completed->carrier)
                ->with('success', 'Carrier snapshot retrieved successfully from FMCSA SAFER.');
        }

        return back()->withInput()->with('error', $completed->error_message ?: 'Unable to retrieve carrier information from SAFER.');
    }

    public function refresh(
        Request $request,
        Carrier $carrier,
        QuotaService $quotaService,
        SaferRequestManager $requestManager
    ): RedirectResponse {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $quota = $quotaService->canPerformSearch($company, true);
        if (! $quota['allowed']) {
            return back()->with('error', $quota['reason']);
        }

        $searchType = $carrier->usdot_number ? 'usdot' : 'mc_mx';
        $searchQuery = $carrier->usdot_number ?: preg_replace('/\D+/', '', (string) $carrier->mc_number);

        $job = ScrapingJob::create([
            'company_id' => $company->id,
            'user_id' => $request->user()->id,
            'carrier_id' => $carrier->id,
            'search_type' => $searchType,
            'search_query' => $searchQuery,
            'is_refresh' => true,
            'status' => 'pending',
        ]);

        $completed = $requestManager->execute($job);

        if ($completed->status === 'completed') {
            return redirect()->route('company.carriers.show', $carrier)
                ->with('success', 'Carrier snapshot refreshed. A new historical snapshot has been saved.');
        }

        return back()->with('error', $completed->error_message ?: 'Failed to refresh carrier snapshot.');
    }

    public function jobStatus(Request $request, ScrapingJob $job): JsonResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($job->company_id === $company->id, 403);

        return response()->json([
            'id' => $job->id,
            'status' => $job->status,
            'carrier_id' => $job->carrier_id,
            'error_message' => $job->error_message,
        ]);
    }
}
