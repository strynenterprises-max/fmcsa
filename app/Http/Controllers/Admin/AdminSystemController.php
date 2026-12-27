<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessCarrierSearchJob;
use App\Models\AuditLog;
use App\Models\BillingNotification;
use App\Models\Carrier;
use App\Models\CarrierSnapshot;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\ExportJob;
use App\Models\PlatformSetting;
use App\Models\ProxySetting;
use App\Models\ScrapingJob;
use App\Models\ScrapingLog;
use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use App\Models\UsageRecord;
use App\Models\User;
use App\Services\Billing\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminSystemController extends Controller
{
    public function analytics(): View
    {
        $totalJobs = ScrapingJob::count();
        $completedJobs = ScrapingJob::where('status', 'completed')->count();
        $failedJobs = ScrapingJob::where('status', 'failed')->count();
        $successRate = ($completedJobs + $failedJobs) > 0
            ? round(($completedJobs / ($completedJobs + $failedJobs)) * 100, 1)
            : 100.0;

        $avgDurationMs = (int) round((float) ScrapingJob::where('status', 'completed')->whereNotNull('duration_ms')->avg('duration_ms'));
        $totalExports = ExportJob::where('status', 'completed')->count();
        $billableCollections = (int) UsageRecord::where('status', '!=', 'void')->sum('quantity');
        $totalUsageUsd = Money::formatDecimal(Money::toMicro((string) UsageRecord::where('status', '!=', 'void')->sum('total_amount')), 2);

        $topCompanies = Company::withCount([
            'scrapingJobs',
            'scrapingJobs as completed_jobs_count' => fn ($q) => $q->where('status', 'completed'),
        ])
            ->withSum(['usageRecords as total_usage_usd' => fn ($q) => $q->where('status', '!=', 'void')], 'total_amount')
            ->orderByDesc('completed_jobs_count')
            ->limit(10)
            ->get();

        $topErrors = ScrapingJob::where('status', 'failed')
            ->whereNotNull('error_code')
            ->selectRaw('error_code, COUNT(*) as count')
            ->groupBy('error_code')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        $stateDistribution = Carrier::whereNotNull('physical_state')
            ->selectRaw('physical_state, COUNT(*) as count')
            ->groupBy('physical_state')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('admin.analytics', compact(
            'totalJobs',
            'completedJobs',
            'failedJobs',
            'successRate',
            'avgDurationMs',
            'totalExports',
            'billableCollections',
            'totalUsageUsd',
            'topCompanies',
            'topErrors',
            'stateDistribution'
        ));
    }

    public function roles(): View
    {
        $roleStats = [
            'super_admins' => User::where('is_super_admin', true)->count(),
            'company_admins' => CompanyUser::where('role', 'company_admin')->where('is_active', true)->count(),
            'employees' => CompanyUser::where('role', 'employee')->where('is_active', true)->count(),
            'inactive_memberships' => CompanyUser::where('is_active', false)->count(),
        ];

        $memberships = CompanyUser::with(['user', 'company'])
            ->latest('id')
            ->paginate(20);

        $permissionMatrix = [
            'search' => 'Search SAFER & Queue Bulk Scans',
            'view' => 'View Carrier Profiles & Database',
            'save' => 'Save Carriers, Notes & Assign Lists',
            'export' => 'Export Carriers to XLSX / CSV',
            'manage_lists' => 'Create & Delete Custom Carrier Lists',
            'company_admin' => 'Manage Team, Billing & Company Settings',
        ];

        return view('admin.roles', compact('roleStats', 'memberships', 'permissionMatrix'));
    }

    public function dataRefresh(Request $request): View
    {
        $staleThreshold = now()->subDays(30);

        $refreshStats = [
            'total_carriers' => Carrier::count(),
            'total_snapshots' => CarrierSnapshot::count(),
            'stale_carriers' => Carrier::where(function ($q) use ($staleThreshold) {
                $q->whereNull('last_snapshot_at')->orWhere('last_snapshot_at', '<', $staleThreshold);
            })->count(),
            'refresh_jobs_today' => ScrapingJob::where('is_refresh', true)->whereDate('created_at', today())->count(),
        ];

        $query = Carrier::withCount('snapshots')->orderBy('last_snapshot_at');

        if ($request->query('filter') === 'stale') {
            $query->where(function ($q) use ($staleThreshold) {
                $q->whereNull('last_snapshot_at')->orWhere('last_snapshot_at', '<', $staleThreshold);
            });
        }

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('legal_name', 'like', "%{$q}%")
                    ->orWhere('usdot_number', 'like', "%{$q}%")
                    ->orWhere('mc_number', 'like', "%{$q}%");
            });
        }

        $carriers = $query->paginate(20)->withQueryString();

        return view('admin.data-refresh', compact('refreshStats', 'carriers'));
    }

    public function triggerRefresh(Request $request, Carrier $carrier): RedirectResponse
    {
        $company = Company::where('status', 'active')->first();
        if (! $company) {
            return back()->with('error', 'No active company context available to queue a refresh job.');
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

        ProcessCarrierSearchJob::dispatch($job);

        AuditLog::record('admin.carrier_refresh_queued', $request->user()->id, null, $carrier);

        return back()->with('success', "Refresh job #{$job->id} queued for {$carrier->legal_name}.");
    }

    public function monitoring(): View
    {
        $dbConnected = true;
        try {
            DB::select('SELECT 1');
        } catch (\Throwable) {
            $dbConnected = false;
        }

        $metrics = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'memory_mb' => round(memory_get_usage(true) / 1048576, 2),
            'db_connected' => $dbConnected,
            'queue_driver' => config('queue.default'),
            'cache_driver' => config('cache.default'),
            'pending_scraping_jobs' => ScrapingJob::whereIn('status', ['pending', 'processing'])->count(),
            'failed_jobs_24h' => ScrapingJob::where('status', 'failed')->where('created_at', '>=', now()->subDay())->count(),
            'active_proxies' => ProxySetting::where('is_active', true)->count(),
            'healthy_proxies' => ProxySetting::where('is_active', true)->where('last_status', 'healthy')->count(),
            'maintenance_mode' => (bool) PlatformSetting::getValue('maintenance_mode', false),
        ];

        $recentErrors = ScrapingLog::with('company')
            ->where('level', 'error')
            ->latest('created_at')
            ->limit(15)
            ->get();

        $proxies = ProxySetting::orderByDesc('is_active')->get();

        return view('admin.monitoring', compact('metrics', 'recentErrors', 'proxies'));
    }

    public function notifications(): View
    {
        $globalBanner = (string) PlatformSetting::getValue('system_notification', '');
        $billingNotifications = BillingNotification::with('company')
            ->latest('created_at')
            ->paginate(20);

        return view('admin.notifications', compact('globalBanner', 'billingNotifications'));
    }

    public function updateBanner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'system_notification' => ['nullable', 'string', 'max:500'],
        ]);

        PlatformSetting::setValue('system_notification', trim((string) ($validated['system_notification'] ?? '')), 'string', 'general');
        AuditLog::record('admin.system_notification_updated', $request->user()->id);

        return back()->with('success', 'Global platform notification banner updated.');
    }

    public function supportTickets(Request $request): View
    {
        $ticketStats = [
            'total' => SupportTicket::count(),
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved' => SupportTicket::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $query = SupportTicket::with(['company', 'user'])->latest();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('ticket_number', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        $tickets = $query->paginate(20)->withQueryString();

        return view('admin.support-tickets.index', compact('ticketStats', 'tickets'));
    }

    public function showSupportTicket(SupportTicket $ticket): View
    {
        $ticket->load(['company', 'user', 'replies.user']);

        return view('admin.support-tickets.show', compact('ticket'));
    }

    public function replySupportTicket(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['nullable', 'in:open,in_progress,resolved,closed'],
        ]);

        SupportTicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'is_staff_reply' => true,
            'message' => $validated['message'],
        ]);

        $newStatus = $validated['status'] ?? ($ticket->status === 'open' ? 'in_progress' : $ticket->status);
        $ticket->update([
            'status' => $newStatus,
            'resolved_at' => in_array($newStatus, ['resolved', 'closed'], true) ? ($ticket->resolved_at ?? now()) : null,
        ]);

        return back()->with('success', 'Reply sent and ticket updated.');
    }
}
