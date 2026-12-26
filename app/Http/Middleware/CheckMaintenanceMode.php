<?php

namespace App\Http\Middleware;

use App\Models\PlatformSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (PlatformSetting::getValue('maintenance_mode', false)) {
            $user = $request->user();
            $isAllowed = ($user && $user->isSuperAdmin())
                || $request->is('login')
                || $request->is('logout')
                || $request->is('admin*');

            if (! $isAllowed) {
                return response()->view('errors.maintenance', [], 503);
            }
        }

        return $next($request);
    }
}
