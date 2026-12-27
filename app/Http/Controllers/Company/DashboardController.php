<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\Billing\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, BillingService $billingService): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $usage = $company->currentMonthUsage();
        $subscription = $company->activeSubscription();
        $billingSummary = $billingService->currentMonthSummary($company);

        $savedCarriersCount = $company->companyCarriers()->where('is_saved', true)->count();
        $listsCount = $company->carrierLists()->count();
        $exportsCount = $company->exportJobs()->where('status', 'completed')->count();
        $teamCount = $company->memberships()->where('is_active', true)->count();

        $recentJobs = $company->scrapingJobs()
            ->with('carrier')
            ->latest()
            ->limit(15)
            ->get();

        $recentCarriers = $company->savedCarriers()
            ->wherePivot('is_saved', true)
            ->with('latestSnapshot')
            ->latest('company_carriers.updated_at')
            ->limit(6)
            ->get();

        $jobStats = [
            'total' => $company->scrapingJobs()->count(),
            'completed' => $company->scrapingJobs()->where('status', 'completed')->count(),
            'queued' => $company->scrapingJobs()->whereIn('status', ['pending', 'processing'])->count(),
            'failed' => $company->scrapingJobs()->where('status', 'failed')->count(),
        ];

        $chartSeries = [
            'daily' => $this->buildDailySeries($company, 14),
            'weekly' => $this->buildWeeklySeries($company, 8),
            'monthly' => $this->buildMonthlySeries($company, 6),
        ];

        return view('company.dashboard', compact(
            'company',
            'usage',
            'subscription',
            'savedCarriersCount',
            'listsCount',
            'exportsCount',
            'teamCount',
            'recentJobs',
            'recentCarriers',
            'jobStats',
            'chartSeries',
            'billingSummary'
        ));
    }

    private function buildDailySeries(Company $company, int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $jobs = $company->scrapingJobs()->where('created_at', '>=', $start)->get(['status', 'created_at']);

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dayJobs = $jobs->filter(fn ($j) => $j->created_at?->format('Y-m-d') === $key);
            $series[] = [
                'label' => $day->format('M d'),
                'success' => $dayJobs->where('status', 'completed')->count(),
                'total' => $dayJobs->count(),
            ];
        }

        return $series;
    }

    private function buildWeeklySeries(Company $company, int $weeks): array
    {
        $start = now()->subWeeks($weeks - 1)->startOfWeek();
        $jobs = $company->scrapingJobs()->where('created_at', '>=', $start)->get(['status', 'created_at']);

        $series = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $weekStart = now()->subWeeks($i)->startOfWeek();
            $weekEnd = (clone $weekStart)->endOfWeek();
            $weekJobs = $jobs->filter(fn ($j) => $j->created_at && $j->created_at->between($weekStart, $weekEnd));
            $series[] = [
                'label' => $weekStart->format('M d'),
                'success' => $weekJobs->where('status', 'completed')->count(),
                'total' => $weekJobs->count(),
            ];
        }

        return $series;
    }

    private function buildMonthlySeries(Company $company, int $months): array
    {
        $start = Carbon::now()->subMonths($months - 1)->startOfMonth();
        $jobs = $company->scrapingJobs()->where('created_at', '>=', $start)->get(['status', 'created_at']);

        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $key = $month->format('Y-m');
            $monthJobs = $jobs->filter(fn ($j) => $j->created_at?->format('Y-m') === $key);
            $series[] = [
                'label' => $month->format('M Y'),
                'success' => $monthJobs->where('status', 'completed')->count(),
                'total' => $monthJobs->count(),
            ];
        }

        return $series;
    }
}
