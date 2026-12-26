<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\Subscription\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $memberships = $company->memberships()->with('user')->latest()->get();
        $availablePermissions = CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS;

        return view('company.team.index', compact('company', 'memberships', 'availablePermissions'));
    }

    public function store(Request $request, QuotaService $quotaService): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $quota = $quotaService->canAddUser($company);
        if (! $quota['allowed']) {
            return back()->with('error', $quota['reason']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(8)->letters()->numbers()],
            'role' => ['required', 'in:company_admin,employee'],
            'permissions' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($validated, $company, $request) {
            $user = User::where('email', $validated['email'])->first();

            if (! $user) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'current_company_id' => $company->id,
                ]);
            }

            CompanyUser::updateOrCreate(
                ['company_id' => $company->id, 'user_id' => $user->id],
                [
                    'role' => $validated['role'],
                    'permissions' => $validated['permissions'] ?? CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS,
                    'invited_by' => $request->user()->id,
                    'joined_at' => now(),
                    'is_active' => true,
                ]
            );

            AuditLog::record('team.member_added', $request->user()->id, $company->id, $user, null, [
                'email' => $user->email,
                'role' => $validated['role'],
            ]);
        });

        return back()->with('success', 'Team member added to workspace.');
    }

    public function update(Request $request, CompanyUser $membership): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($membership->company_id === $company->id, 403);

        $validated = $request->validate([
            'role' => ['required', 'in:company_admin,employee'],
            'permissions' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $membership->update([
            'role' => $validated['role'],
            'permissions' => $validated['permissions'] ?? [],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Team member permissions updated.');
    }

    public function destroy(Request $request, CompanyUser $membership): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($membership->company_id === $company->id, 403);

        if ($membership->user_id === $company->owner_id) {
            return back()->with('error', 'Cannot remove the company owner.');
        }

        $membership->delete();

        return back()->with('success', 'Team member removed.');
    }
}
