<?php

namespace App\Http\Controllers\Carrier;

use App\Http\Controllers\Controller;
use App\Models\CarrierList;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierListController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $lists = $company->carrierLists()->withCount('items')->latest()->get();

        return view('carrier.lists.index', compact('company', 'lists'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $company->carrierLists()->create([
            'created_by' => $request->user()->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? '#0d6efd',
        ]);

        return back()->with('success', 'Carrier list created.');
    }

    public function show(Request $request, CarrierList $list): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($list->company_id === $company->id, 403);

        $carriers = $list->carriers()->with('latestSnapshot')->paginate(20);

        return view('carrier.lists.show', compact('company', 'list', 'carriers'));
    }

    public function destroy(Request $request, CarrierList $list): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($list->company_id === $company->id, 403);

        $list->delete();

        return redirect()->route('company.lists.index')->with('success', 'List deleted.');
    }
}
