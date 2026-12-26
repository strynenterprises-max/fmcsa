<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CompanySettingsController extends Controller
{
    public function scrapingHistory(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $jobs = $company->scrapingJobs()->with(['carrier', 'user'])->latest()->paginate(25);

        return view('company.scraping-history', compact('company', 'jobs'));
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
}
