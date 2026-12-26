<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\CarrierSnapshot;
use App\Models\CompanyCarrier;
use App\Models\PlatformSetting;
use App\Models\ScrapingJob;
use App\Models\ScrapingLog;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOperationsController extends Controller
{
    public function users(Request $request): View
    {
        $query = User::with('companies');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        if ($role = $request->query('role')) {
            if ($role === 'super_admin') {
                $query->where('is_super_admin', true);
            } elseif ($role === 'tenant') {
                $query->where('is_super_admin', false);
            }
        }

        if ($status = $request->query('status')) {
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($status === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query->latest()->paginate(25)->withQueryString();

        $userStats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'super_admins' => User::where('is_super_admin', true)->count(),
        ];

        return view('admin.users.index', compact('users', 'userStats'));
    }

    public function exportUsers(): StreamedResponse
    {
        $fileName = 'saferintel-users-' . now()->format('Ymd-His') . '.csv';
        $users = User::with('companies')->latest()->get();

        return response()->streamDownload(function () use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Phone', 'Role', 'Companies', 'Verified', 'Active', 'Last Login', 'Created At']);

            foreach ($users as $u) {
                fputcsv($handle, [
                    $u->id,
                    $u->name,
                    $u->email,
                    $u->phone ?? '',
                    $u->is_super_admin ? 'Super Admin' : 'Tenant User',
                    $u->companies->pluck('name')->implode('; '),
                    $u->email_verified_at ? 'Yes' : 'No',
                    $u->is_active ? 'Yes' : 'No',
                    $u->last_login_at?->toDateTimeString() ?? 'Never',
                    $u->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own Super Admin account.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record($user->is_active ? 'admin.user_activated' : 'admin.user_deactivated', $request->user()->id, null, $user);

        return back()->with('success', "User \"{$user->name}\" is now " . ($user->is_active ? 'active' : 'inactive') . '.');
    }

    public function carriers(Request $request): View
    {
        $query = Carrier::withCount(['snapshots', 'companyCarriers']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('legal_name', 'like', "%{$q}%")
                    ->orWhere('dba_name', 'like', "%{$q}%")
                    ->orWhere('usdot_number', 'like', "%{$q}%")
                    ->orWhere('mc_number', 'like', "%{$q}%")
                    ->orWhere('mx_number', 'like', "%{$q}%");
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'active') {
                $query->where('usdot_status', 'like', '%ACTIVE%');
            } elseif ($status === 'inactive') {
                $query->where(function ($sub) {
                    $sub->whereNull('usdot_status')->orWhere('usdot_status', 'not like', '%ACTIVE%');
                });
            }
        }

        if ($state = trim((string) $request->query('state'))) {
            $query->where('physical_state', strtoupper($state));
        }

        $carriers = $query->latest('last_snapshot_at')->paginate(25)->withQueryString();

        $carrierStats = [
            'total' => Carrier::count(),
            'active' => Carrier::where('usdot_status', 'like', '%ACTIVE%')->count(),
            'snapshots' => CarrierSnapshot::count(),
            'saved_links' => CompanyCarrier::where('is_saved', true)->count(),
        ];

        return view('admin.carriers.index', compact('carriers', 'carrierStats'));
    }

    public function exportCarriers(): StreamedResponse
    {
        $fileName = 'saferintel-carriers-' . now()->format('Ymd-His') . '.csv';
        $carriers = Carrier::withCount(['snapshots', 'companyCarriers'])->latest('last_snapshot_at')->get();

        return response()->streamDownload(function () use ($carriers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Legal Name', 'DBA', 'USDOT', 'MC', 'MX', 'State', 'USDOT Status', 'Power Units', 'Drivers', 'Safety Rating', 'Snapshots', 'Saved By Companies', 'Last Snapshot']);

            foreach ($carriers as $c) {
                fputcsv($handle, [
                    $c->id,
                    $c->legal_name ?? 'Unavailable',
                    $c->dba_name ?? '',
                    $c->usdot_number ?? '',
                    $c->mc_number ?? '',
                    $c->mx_number ?? '',
                    $c->physical_state ?? '',
                    $c->usdot_status ?? 'Unavailable',
                    $c->power_units ?? 'Unavailable',
                    $c->drivers ?? 'Unavailable',
                    $c->safety_rating ?? 'Unavailable',
                    $c->snapshots_count,
                    $c->company_carriers_count,
                    $c->last_snapshot_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function scrapingJobs(Request $request): View
    {
        $query = ScrapingJob::with(['company', 'carrier', 'proxy']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('search_query', 'like', "%{$q}%")
                    ->orWhere('error_code', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'queued') {
                $query->whereIn('status', ['pending', 'processing']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($type = $request->query('search_type')) {
            $query->where('search_type', $type);
        }

        $jobs = $query->latest()->paginate(30)->withQueryString();

        $jobStats = [
            'total' => ScrapingJob::count(),
            'completed' => ScrapingJob::where('status', 'completed')->count(),
            'queued' => ScrapingJob::whereIn('status', ['pending', 'processing'])->count(),
            'failed' => ScrapingJob::where('status', 'failed')->count(),
        ];

        return view('admin.scraping.jobs', compact('jobs', 'jobStats'));
    }

    public function scrapingLogs(Request $request): View
    {
        $query = ScrapingLog::with(['company', 'job']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('event', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%")
                    ->orWhere('scraping_job_id', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        if ($level = $request->query('level')) {
            $query->where('level', $level);
        }

        $logs = $query->latest('created_at')->paginate(40)->withQueryString();

        $logStats = [
            'total' => ScrapingLog::count(),
            'info' => ScrapingLog::where('level', 'info')->count(),
            'warning' => ScrapingLog::where('level', 'warning')->count(),
            'error' => ScrapingLog::where('level', 'error')->count(),
        ];

        return view('admin.scraping.logs', compact('logs', 'logStats'));
    }

    public function exportScrapingLogs(): StreamedResponse
    {
        $fileName = 'saferintel-scraping-logs-' . now()->format('Ymd-His') . '.csv';
        $logs = ScrapingLog::with(['company', 'job'])->latest('created_at')->limit(1000)->get();

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Timestamp', 'Company', 'Job ID', 'Level', 'Event', 'Message']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->created_at?->toDateTimeString() ?? '',
                    $log->company?->name ?? 'System',
                    $log->scraping_job_id ?? '',
                    $log->level,
                    $log->event,
                    $log->message,
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function subscriptions(Request $request): View
    {
        $query = Subscription::with(['company', 'plan']);

        if ($q = trim((string) $request->query('q'))) {
            $query->whereHas('company', fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($cycle = $request->query('cycle')) {
            $query->where('billing_cycle', $cycle);
        }

        $subscriptions = $query->latest()->paginate(25)->withQueryString();
        $invoices = SubscriptionInvoice::with('company')->latest()->limit(15)->get();

        $subStats = [
            'active' => Subscription::where('status', 'active')->count(),
            'trialing' => Subscription::where('status', 'trialing')->count(),
            'expired' => Subscription::whereIn('status', ['expired', 'cancelled'])->count(),
            'revenue' => SubscriptionInvoice::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'invoices', 'subStats'));
    }

    public function exportSubscriptions(): StreamedResponse
    {
        $fileName = 'saferintel-subscriptions-' . now()->format('Ymd-His') . '.csv';
        $subs = Subscription::with(['company', 'plan'])->latest()->get();

        return response()->streamDownload(function () use ($subs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Company', 'Plan', 'Cycle', 'Status', 'Starts At', 'Ends / Trial Ends', 'Created At']);

            foreach ($subs as $sub) {
                fputcsv($handle, [
                    $sub->id,
                    $sub->company?->name ?? 'N/A',
                    $sub->plan?->name ?? 'None',
                    $sub->billing_cycle,
                    $sub->status,
                    $sub->starts_at?->toDateString() ?? '',
                    ($sub->trial_ends_at ?? $sub->ends_at)?->toDateString() ?? '',
                    $sub->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    public function settings(): View
    {
        $settings = PlatformSetting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_mode' => ['required', 'in:open,approval_required,invite_only'],
            'require_email_verification' => ['nullable', 'boolean'],
            'safer_request_timeout' => ['required', 'integer', 'min:5', 'max:120'],
            'max_concurrent_scraping_tasks' => ['required', 'integer', 'min:1', 'max:100'],
            'data_retention_days' => ['required', 'integer', 'min:30', 'max:3650'],
            'charge_credit_on_refresh' => ['nullable', 'boolean'],
            'charge_credit_on_failed' => ['nullable', 'boolean'],
            'maintenance_mode' => ['nullable', 'boolean'],
            'system_notification' => ['nullable', 'string', 'max:500'],
        ]);

        PlatformSetting::setValue('registration_mode', $validated['registration_mode'], 'string', 'registration');
        PlatformSetting::setValue('require_email_verification', $request->boolean('require_email_verification'), 'boolean', 'registration');
        PlatformSetting::setValue('safer_request_timeout', $validated['safer_request_timeout'], 'integer', 'scraping');
        PlatformSetting::setValue('max_concurrent_scraping_tasks', $validated['max_concurrent_scraping_tasks'], 'integer', 'scraping');
        PlatformSetting::setValue('data_retention_days', $validated['data_retention_days'], 'integer', 'retention');
        PlatformSetting::setValue('charge_credit_on_refresh', $request->boolean('charge_credit_on_refresh'), 'boolean', 'scraping');
        PlatformSetting::setValue('charge_credit_on_failed', $request->boolean('charge_credit_on_failed'), 'boolean', 'scraping');
        PlatformSetting::setValue('maintenance_mode', $request->boolean('maintenance_mode'), 'boolean', 'general');
        PlatformSetting::setValue('system_notification', $validated['system_notification'] ?? '', 'string', 'general');

        AuditLog::record('admin.settings_updated', $request->user()->id, null, null, null, $validated);

        return back()->with('success', 'Platform settings updated.');
    }

    public function auditLogs(Request $request): View
    {
        $query = AuditLog::with(['user', 'company']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('action', 'like', "%{$q}%")
                    ->orWhere('ip_address', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%"))
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        if ($scope = $request->query('scope')) {
            if ($scope === 'admin') {
                $query->where('action', 'like', 'admin.%');
            } elseif ($scope === 'tenant') {
                $query->where('action', 'not like', 'admin.%');
            }
        }

        $logs = $query->latest('created_at')->paginate(40)->withQueryString();

        $auditStats = [
            'total' => AuditLog::count(),
            'admin_actions' => AuditLog::where('action', 'like', 'admin.%')->count(),
            'today' => AuditLog::where('created_at', '>=', now()->startOfDay())->count(),
            'unique_actors' => AuditLog::whereNotNull('user_id')->distinct('user_id')->count('user_id'),
        ];

        return view('admin.audit-logs.index', compact('logs', 'auditStats'));
    }

    public function exportAuditLogs(): StreamedResponse
    {
        $fileName = 'saferintel-audit-logs-' . now()->format('Ymd-His') . '.csv';
        $logs = AuditLog::with(['user', 'company'])->latest('created_at')->limit(1000)->get();

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Timestamp', 'User', 'Company', 'Action', 'IP Address']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->created_at?->toDateTimeString() ?? '',
                    $log->user?->email ?? 'System',
                    $log->company?->name ?? 'Platform',
                    $log->action,
                    $log->ip_address ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }
}
