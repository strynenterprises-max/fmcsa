<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\ExportJob;
use App\Models\ScrapingJob;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'suspended_companies' => Company::where('status', 'suspended')->count(),
            'pending_companies' => Company::where('status', 'pending_approval')->count(),
            'total_users' => User::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'trial_subscriptions' => Subscription::where('status', 'trialing')->count(),
            'expired_subscriptions' => Subscription::whereIn('status', ['expired', 'cancelled'])->count(),
            'total_searches' => ScrapingJob::count(),
            'successful_scrapes' => ScrapingJob::where('status', 'completed')->count(),
            'failed_scrapes' => ScrapingJob::where('status', 'failed')->count(),
            'stored_carriers' => Carrier::count(),
            'total_exports' => ExportJob::where('status', 'completed')->count(),
            'queued_jobs' => ScrapingJob::whereIn('status', ['pending', 'processing'])->count(),
            'memory_usage_mb' => round(memory_get_usage(true) / 1048576, 2),
            'php_version' => PHP_VERSION,
        ];

        $recentCompanies = Company::with(['owner', 'latestSubscription.plan'])
            ->latest()
            ->limit(8)
            ->get();

        $recentJobs = ScrapingJob::with(['company', 'carrier'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCompanies', 'recentJobs'));
    }
}
