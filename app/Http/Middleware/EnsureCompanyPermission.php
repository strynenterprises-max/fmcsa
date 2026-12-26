<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $company = $request->attributes->get('company') ?? app(Company::class);

        if (! $user || ! $company) {
            abort(403);
        }

        if ($permission === 'company_admin') {
            if (! $user->isCompanyAdmin($company) && ! $user->isSuperAdmin()) {
                abort(403, 'Company administrator permission is required.');
            }

            return $next($request);
        }

        if (! $user->hasCompanyPermission($company, $permission)) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}
