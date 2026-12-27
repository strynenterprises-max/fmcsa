<?php

namespace App\Http\Controllers\Carrier;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\CarrierListItem;
use App\Models\CarrierNote;
use App\Models\Company;
use App\Models\CompanyCarrier;
use App\Services\Subscription\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $baseQuery = $company->savedCarriers()->wherePivot('is_saved', true);

        $carrierStats = [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('carriers.usdot_status', 'like', 'ACTIVE%')->count(),
            'power_units' => (int) (clone $baseQuery)->sum('carriers.power_units'),
            'drivers' => (int) (clone $baseQuery)->sum('carriers.drivers'),
            'max_saved' => $company->effectiveMaxSavedCarriers(),
        ];

        $query = $company->savedCarriers()
            ->wherePivot('is_saved', true)
            ->with('latestSnapshot');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('carriers.legal_name', 'like', "%{$search}%")
                    ->orWhere('carriers.dba_name', 'like', "%{$search}%")
                    ->orWhere('carriers.usdot_number', 'like', "%{$search}%")
                    ->orWhere('carriers.mc_number', 'like', "%{$search}%")
                    ->orWhere('carriers.mx_number', 'like', "%{$search}%");
            });
        }

        if ($state = $request->query('state')) {
            $query->where('carriers.physical_state', strtoupper($state));
        }

        if ($status = $request->query('status')) {
            if (strtolower($status) === 'active') {
                $query->where('carriers.usdot_status', 'like', 'ACTIVE%');
            } elseif (strtolower($status) === 'inactive') {
                $query->where(function ($q) {
                    $q->whereNull('carriers.usdot_status')
                        ->orWhere('carriers.usdot_status', 'not like', 'ACTIVE%');
                });
            } else {
                $query->where('carriers.usdot_status', 'like', "%{$status}%");
            }
        }

        if ($rating = $request->query('rating')) {
            $query->where('carriers.safety_rating', 'like', "%{$rating}%");
        }

        if ($minPower = $request->query('min_power_units')) {
            $query->where('carriers.power_units', '>=', (int) $minPower);
        }

        if ($minDrivers = $request->query('min_drivers')) {
            $query->where('carriers.drivers', '>=', (int) $minDrivers);
        }

        if ($cargo = $request->query('cargo')) {
            $query->whereHas('latestSnapshot.cargo', function ($q) use ($cargo) {
                $q->where('cargo_type', $cargo)->where('is_selected', true);
            });
        }

        $sort = $request->query('sort', 'retrieved_desc');
        match ($sort) {
            'name_asc' => $query->orderBy('carriers.legal_name'),
            'power_desc' => $query->orderByDesc('carriers.power_units'),
            default => $query->orderByDesc('carriers.last_snapshot_at'),
        };

        $carriers = $query->paginate(20)->withQueryString();
        $lists = $company->carrierLists()->orderBy('name')->get();

        return view('carrier.index', compact('company', 'carriers', 'lists', 'carrierStats'));
    }

    public function show(Request $request, Carrier $carrier): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $companyCarrier = CompanyCarrier::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->first();

        if ($companyCarrier) {
            $companyCarrier->updateQuietly(['last_viewed_at' => now()]);
        }

        $snapshots = $carrier->snapshots()->limit(20)->get();
        $snapshotId = $request->query('snapshot_id');
        $snapshot = $snapshotId
            ? $carrier->snapshots()->where('id', $snapshotId)->firstOrFail()
            : ($carrier->latestSnapshot ?? $snapshots->first());

        $notes = CarrierNote::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->with('user')
            ->latest()
            ->get();

        $lists = $company->carrierLists()->orderBy('name')->get();
        $assignedListIds = CarrierListItem::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->pluck('carrier_list_id')
            ->toArray();

        $logs = $company->scrapingJobs()
            ->where('carrier_id', $carrier->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('carrier.show', compact(
            'company',
            'carrier',
            'snapshot',
            'snapshots',
            'companyCarrier',
            'notes',
            'lists',
            'assignedListIds',
            'logs'
        ));
    }

    public function save(Request $request, Carrier $carrier, QuotaService $quotaService): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $existing = CompanyCarrier::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->first();

        if (! $existing || ! $existing->is_saved) {
            $quota = $quotaService->canSaveCarrier($company);
            if (! $quota['allowed']) {
                return back()->with('error', $quota['reason']);
            }
        }

        CompanyCarrier::updateOrCreate(
            ['company_id' => $company->id, 'carrier_id' => $carrier->id],
            ['saved_by' => $request->user()->id, 'is_saved' => true, 'last_viewed_at' => now()]
        );

        return back()->with('success', 'Carrier saved to your company database.');
    }

    public function destroy(Request $request, Carrier $carrier): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        CompanyCarrier::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->update(['is_saved' => false]);

        CarrierListItem::where('company_id', $company->id)
            ->where('carrier_id', $carrier->id)
            ->delete();

        return redirect()->route('company.carriers.index')
            ->with('success', 'Carrier removed from your company workspace.');
    }

    public function storeNote(Request $request, Carrier $carrier): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        CarrierNote::create([
            'company_id' => $company->id,
            'carrier_id' => $carrier->id,
            'user_id' => $request->user()->id,
            'note' => $validated['note'],
        ]);

        return back()->with('success', 'Note added.');
    }

    public function addToList(Request $request, Carrier $carrier): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'carrier_list_id' => ['required', 'integer'],
        ]);

        $list = $company->carrierLists()->findOrFail($validated['carrier_list_id']);

        CarrierListItem::firstOrCreate([
            'carrier_list_id' => $list->id,
            'company_id' => $company->id,
            'carrier_id' => $carrier->id,
        ], [
            'added_by' => $request->user()->id,
        ]);

        return back()->with('success', "Added carrier to list \"{$list->name}\".");
    }
}
