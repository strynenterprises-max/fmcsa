<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\PlatformSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CompanySettingsController extends Controller
{
    public function scrapingHistory(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $query = $company->scrapingJobs()->with(['carrier', 'user']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('search_query', 'like', "%{$q}%")
                    ->orWhere('error_code', 'like', "%{$q}%")
                    ->orWhereHas('carrier', fn ($c) => $c->where('legal_name', 'like', "%{$q}%"));
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'queued') {
                $query->whereIn('status', ['pending', 'processing']);
            } else {
                $query->where('status', $status);
            }
        }

        $jobs = $query->latest()->paginate(25)->withQueryString();

        $jobStats = [
            'total' => $company->scrapingJobs()->count(),
            'completed' => $company->scrapingJobs()->where('status', 'completed')->count(),
            'queued' => $company->scrapingJobs()->whereIn('status', ['pending', 'processing'])->count(),
            'failed' => $company->scrapingJobs()->where('status', 'failed')->count(),
        ];

        return view('company.scraping-history', compact('company', 'jobs', 'jobStats'));
    }

    public function scrapingHistoryPoll(Request $request): JsonResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $stats = [
            'total' => $company->scrapingJobs()->count(),
            'completed' => $company->scrapingJobs()->where('status', 'completed')->count(),
            'queued' => $company->scrapingJobs()->whereIn('status', ['pending', 'processing'])->count(),
            'failed' => $company->scrapingJobs()->where('status', 'failed')->count(),
        ];

        $jobs = $company->scrapingJobs()
            ->with(['carrier', 'user'])
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn ($job) => [
                'id' => $job->id,
                'search_type' => strtoupper($job->search_type),
                'search_query' => $job->search_query,
                'is_refresh' => (bool) $job->is_refresh,
                'carrier_name' => $job->carrier?->legal_name,
                'carrier_url' => $job->carrier ? route('company.carriers.show', $job->carrier) : null,
                'user_name' => $job->user?->name ?? 'System',
                'status' => $job->status,
                'error_code' => $job->error_code,
                'error_message' => $job->error_message,
                'duration_ms' => $job->duration_ms,
                'created_at' => $job->created_at->format('Y-m-d H:i'),
            ]);

        return response()->json([
            'stats' => $stats,
            'jobs' => $jobs,
        ]);
    }

    public function processQueue(Request $request): JsonResponse
    {
        $lock = Cache::lock('safer_web_queue_runner', 25);

        if (! $lock->get()) {
            return response()->json(['status' => 'busy']);
        }

        try {
            @set_time_limit(60);
            Artisan::call('queue:work', [
                '--stop-when-empty' => true,
                '--max-time' => 15,
                '--tries' => 2,
                '--sleep' => 0,
            ]);
        } finally {
            $lock->release();
        }

        return $this->scrapingHistoryPoll($request);
    }

    public function settings(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        return view('company.settings', compact('company'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'company_size' => ['nullable', 'string', 'max:50'],
        ]);

        $company->update($validated);

        return back()->with('success', 'Company settings updated.');
    }

    public function profile(Request $request): View
    {
        return view('company.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $data = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function notifications(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $globalBanner = (string) PlatformSetting::getValue('system_notification', '');
        $billingNotifications = $company->billingNotifications()->latest('created_at')->paginate(15);
        $recentJobs = $company->scrapingJobs()->with('carrier')->latest()->limit(8)->get();

        return view('company.notifications', compact('company', 'globalBanner', 'billingNotifications', 'recentJobs'));
    }

    public function activityLogs(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $query = AuditLog::with('user')
            ->where('company_id', $company->id)
            ->latest('created_at');

        if ($action = trim((string) $request->query('action'))) {
            $query->where('action', 'like', "%{$action}%");
        }
        if ($userId = $request->query('user_id')) {
            $query->where('user_id', (int) $userId);
        }

        $logs = $query->paginate(25)->withQueryString();
        $teamMembers = $company->users()->orderBy('name')->get(['users.id', 'users.name']);

        return view('company.activity-logs', compact('company', 'logs', 'teamMembers'));
    }
}
