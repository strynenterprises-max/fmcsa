<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Plan;
use App\Models\PlatformSetting;
use App\Models\User;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(Request $request): View
    {
        $registrationMode = PlatformSetting::getValue('registration_mode', 'open');
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $selectedPlan = $request->query('plan', PlatformSetting::getValue('default_trial_plan_slug', 'starter'));

        return view('auth.register', compact('registrationMode', 'plans', 'selectedPlan'));
    }

    public function register(Request $request, SubscriptionService $subscriptionService): RedirectResponse
    {
        $registrationMode = PlatformSetting::getValue('registration_mode', 'open');
        if ($registrationMode === 'invite_only') {
            abort(403, 'Registration is currently invite-only.');
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'phone' => ['required', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'company_size' => ['nullable', 'string', 'max:50'],
            'plan_slug' => ['nullable', 'string', 'exists:plans,slug'],
            'terms' => ['accepted'],
        ]);

        $plan = ! empty($validated['plan_slug'])
            ? Plan::where('slug', $validated['plan_slug'])->where('is_active', true)->first()
            : null;

        $requireVerification = PlatformSetting::getValue('require_email_verification', true);

        [$user, $company] = DB::transaction(function () use ($validated, $registrationMode, $requireVerification, $plan, $subscriptionService) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => $requireVerification ? null : now(),
                'is_super_admin' => false,
                'is_active' => true,
            ]);

            $baseSlug = Str::slug($validated['company_name']) ?: 'company';
            $slug = $baseSlug;
            $counter = 1;
            while (Company::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter++;
            }

            $company = Company::create([
                'name' => $validated['company_name'],
                'slug' => $slug,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'],
                'website' => $validated['website'] ?? null,
                'company_size' => $validated['company_size'] ?? null,
                'status' => $registrationMode === 'approval_required' ? 'pending_approval' : 'active',
                'owner_id' => $user->id,
                'last_activity_at' => now(),
            ]);

            CompanyUser::create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'role' => 'company_admin',
                'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS,
                'joined_at' => now(),
                'is_active' => true,
            ]);

            $user->update(['current_company_id' => $company->id]);

            $company->getOrCreateBillingSetting();
            if (Plan::where('is_active', true)->exists()) {
                $subscriptionService->assignDefaultTrial($company, $plan);
            }

            AuditLog::record('company.registered', $user->id, $company->id, $company, null, [
                'company_name' => $company->name,
                'status' => $company->status,
            ]);

            return [$user, $company];
        });

        if ($requireVerification) {
            event(new Registered($user));
        }

        Auth::login($user);

        if ($requireVerification) {
            return redirect()->route('verification.notice');
        }

        return redirect()->route('company.dashboard')
            ->with('success', 'Welcome! Your company workspace has been created.');
    }
}
