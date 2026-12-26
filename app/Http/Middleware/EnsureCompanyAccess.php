<?php

namespace App\Http\Middleware;

use App\Models\Company;
use App\Models\PlatformSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            abort(403, 'Your user account is inactive.');
        }

        if (PlatformSetting::getValue('require_email_verification', true) && ! $user->hasVerifiedEmail() && ! $user->isSuperAdmin()) {
            return redirect()->route('verification.notice');
        }

        $company = $user->resolveCompany();

        if (! $company) {
            if ($user->isSuperAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'No active company workspace found for your account.');
        }

        if ($company->isSuspended()) {
            return response()->view('auth.company-status', [
                'company' => $company,
                'title' => 'Company Workspace Suspended',
                'message' => $company->suspension_reason ?: 'Your company workspace has been suspended by the platform administrator.',
            ], 403);
        }

        if ($company->isPendingApproval()) {
            return response()->view('auth.company-status', [
                'company' => $company,
                'title' => 'Account Pending Approval',
                'message' => 'Your company registration is currently awaiting administrator approval.',
            ], 403);
        }

        $request->attributes->set('company', $company);
        app()->instance(Company::class, $company);

        $company->updateQuietly(['last_activity_at' => now()]);

        return $next($request);
    }
}
