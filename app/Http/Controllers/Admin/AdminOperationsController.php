<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\PlatformSetting;
use App\Models\ScrapingJob;
use App\Models\ScrapingLog;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOperationsController extends Controller
{
    public function users(): View
    {
        $users = User::with('companies')->latest()->paginate(25);

        return view('admin.users.index', compact('users'));
    }

    public function carriers(Request $request): View
    {
        $query = Carrier::query();
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('legal_name', 'like', "%{$q}%")
                    ->orWhere('usdot_number', 'like', "%{$q}%")
                    ->orWhere('mc_number', 'like', "%{$q}%");
            });
        }
        $carriers = $query->latest('last_snapshot_at')->paginate(25)->withQueryString();

        return view('admin.carriers.index', compact('carriers'));
    }

    public function scrapingJobs(): View
    {
        $jobs = ScrapingJob::with(['company', 'carrier', 'proxy'])->latest()->paginate(30);

        return view('admin.scraping.jobs', compact('jobs'));
    }

    public function scrapingLogs(): View
    {
        $logs = ScrapingLog::with(['company', 'job'])->latest('created_at')->paginate(40);

        return view('admin.scraping.logs', compact('logs'));
    }

    public function subscriptions(): View
    {
        $subscriptions = Subscription::with(['company', 'plan'])->latest()->paginate(25);
        $invoices = SubscriptionInvoice::with('company')->latest()->limit(20)->get();

        return view('admin.subscriptions.index', compact('subscriptions', 'invoices'));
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

    public function auditLogs(): View
    {
        $logs = AuditLog::with(['user', 'company'])->latest('created_at')->paginate(40);

        return view('admin.audit-logs.index', compact('logs'));
    }
}
