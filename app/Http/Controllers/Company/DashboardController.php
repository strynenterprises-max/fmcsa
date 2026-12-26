<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $usage = $company->currentMonthUsage();
        $subscription = $company->activeSubscription();

        $savedCarriersCount = $company->companyCarriers()->where('is_saved', true)->count();
        $listsCount = $company->carrierLists()->count();
        $recentJobs = $company->scrapingJobs()
            ->with('carrier')
            ->latest()
            ->limit(8)
            ->get();

        $recentCarriers = $company->savedCarriers()
            ->wherePivot('is_saved', true)
            ->with('latestSnapshot')
            ->latest('company_carriers.updated_at')
            ->limit(6)
            ->get();

        return view('company.dashboard', compact(
            'company',
            'usage',
            'subscription',
            'savedCarriersCount',
            'listsCount',
            'recentJobs',
            'recentCarriers'
        ));
    }
}
