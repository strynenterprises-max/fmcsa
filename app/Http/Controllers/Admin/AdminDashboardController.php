<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\ExportJob;
use App\Models\Invoice;
use App\Models\ScrapingJob;
use App\Models\UsageRecord;
use App\Models\User;
use App\Services\Billing\Money;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $currentPeriod = now()->format('Y-m');
        $monthUsageMicro = Money::toMicro((string) UsageRecord::where('billing_period', $currentPeriod)->where('status', '!=', 'void')->sum('total_amount'));
        $outstandingMicro = Money::toMicro((string) Invoice::whereIn('status', ['issued', 'partially_paid', 'overdue'])->sum('outstanding_balance'));

        $stats = [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'suspended_companies' => Company::where('status', 'suspended')->count(),
            'pending_companies' => Company::where('status', 'pending_approval')->count(),
            'total_users' => User::count(),
            'month_collections' => (int) UsageRecord::where('billing_period', $currentPeriod)->where('status', '!=', 'void')->sum('quantity'),
            'month_usage_usd' => Money::formatDecimal($monthUsageMicro, 2),
            'outstanding_usd' => Money::formatDecimal($outstandingMicro, 2),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),
            'total_searches' => ScrapingJob::count(),
            'successful_scrapes' => ScrapingJob::where('status', 'completed')->count(),
            'failed_scrapes' => ScrapingJob::where('status', 'failed')->count(),
            'stored_carriers' => Carrier::count(),
            'total_exports' => ExportJob::where('status', 'completed')->count(),
            'queued_jobs' => ScrapingJob::whereIn('status', ['pending', 'processing'])->count(),
            'memory_usage_mb' => round(memory_get_usage(true) / 1048576, 2),
            'php_version' => PHP_VERSION,
        ];

        $recentCompanies = Company::with(['owner', 'billingSetting'])
            ->latest()
            ->limit(8)
            ->get();

        $recentJobs = ScrapingJob::with(['company', 'carrier'])
            ->latest()
            ->limit(15)
            ->get();

        $chartSeries = [
            'daily' => $this->buildDailySeries(14),
            'weekly' => $this->buildWeeklySeries(8),
            'monthly' => $this->buildMonthlySeries(6),
        ];

        return view('admin.dashboard', compact('stats', 'recentCompanies', 'recentJobs', 'chartSeries'));
    }

    public function export(): StreamedResponse
    {
        $fileName = 'saferintel-admin-report-' . now()->format('Ymd-His') . '.csv';
        $jobs = ScrapingJob::with(['company', 'carrier'])->latest()->limit(500)->get();

        return response()->streamDownload(function () use ($jobs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Job ID', 'Company', 'Search Type', 'Query', 'Carrier', 'Status', 'Error Code', 'Duration (ms)', 'Created At']);

            foreach ($jobs as $job) {
                fputcsv($handle, [
                    $job->id,
                    $job->company?->name ?? 'N/A',
                    strtoupper($job->search_type),
                    $job->search_query,
                    $job->carrier?->legal_name ?? 'N/A',
                    $job->status,
                    $job->error_code ?? '',
                    $job->duration_ms ?? '',
                    $job->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function buildDailySeries(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $jobs = ScrapingJob::where('created_at', '>=', $start)->get(['status', 'created_at']);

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

    private function buildWeeklySeries(int $weeks): array
    {
        $start = now()->subWeeks($weeks - 1)->startOfWeek();
        $jobs = ScrapingJob::where('created_at', '>=', $start)->get(['status', 'created_at']);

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

    private function buildMonthlySeries(int $months): array
    {
        $start = Carbon::now()->subMonths($months - 1)->startOfMonth();
        $jobs = ScrapingJob::where('created_at', '>=', $start)->get(['status', 'created_at']);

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
