<?php

namespace App\Http\Controllers\Carrier;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\ExportJob;
use App\Services\Export\CarrierExporter;
use App\Services\Subscription\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $baseQuery = $company->exportJobs();
        $exportStats = [
            'total' => (clone $baseQuery)->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'total_rows' => (int) (clone $baseQuery)->where('status', 'completed')->sum('row_count'),
            'saved_carriers' => $company->savedCarriers()->wherePivot('is_saved', true)->count(),
        ];

        $query = $company->exportJobs()->with('user')->latest();

        if ($format = $request->query('format')) {
            if (in_array(strtolower($format), ['xlsx', 'csv'], true)) {
                $query->where('format', strtolower($format));
            }
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where('file_name', 'like', "%{$search}%");
        }

        $exports = $query->paginate(20)->withQueryString();
        $availableColumns = CarrierExporter::AVAILABLE_COLUMNS;

        return view('carrier.exports.index', compact('company', 'exports', 'availableColumns', 'exportStats'));
    }

    public function store(Request $request, CarrierExporter $exporter, QuotaService $quotaService): RedirectResponse|BinaryFileResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'format' => ['required', 'in:xlsx,csv'],
            'scope' => ['required', 'in:single,selected,filtered,all'],
            'carrier_id' => ['nullable', 'integer'],
            'carrier_ids' => ['nullable', 'array'],
            'carrier_ids.*' => ['integer'],
            'columns' => ['nullable', 'array'],
        ]);

        if ($validated['scope'] !== 'single' && ! $quotaService->canBulkExport($company)) {
            return back()->with('error', 'Bulk exports require a Growth or Enterprise plan. Please upgrade your subscription.');
        }

        if ($validated['scope'] === 'single') {
            $carrier = Carrier::findOrFail($validated['carrier_id']);
            $carriers = new \Illuminate\Database\Eloquent\Collection([$carrier]);
        } elseif ($validated['scope'] === 'selected') {
            $ids = $validated['carrier_ids'] ?? [];
            $carriers = $company->savedCarriers()
                ->wherePivot('is_saved', true)
                ->whereIn('carriers.id', $ids)
                ->get();
        } else {
            $carriers = $company->savedCarriers()
                ->wherePivot('is_saved', true)
                ->get();
        }

        if ($carriers->isEmpty()) {
            return back()->with('error', 'No carriers matched your export selection.');
        }

        $exportJob = $exporter->export(
            $company,
            $request->user()->id,
            $carriers,
            $validated['format'],
            $validated['scope'],
            $validated['columns'] ?? null,
            $request->only(['q', 'state', 'status', 'rating'])
        );

        return redirect()->route('company.exports.index')
            ->with('success', "Export completed ({$exportJob->row_count} carriers).")
            ->with('download_export_id', $exportJob->id);
    }

    public function download(Request $request, ExportJob $export): BinaryFileResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($export->company_id === $company->id, 403);
        abort_unless($export->status === 'completed' && $export->file_path && Storage::disk('local')->exists($export->file_path), 404);

        return response()->download(Storage::disk('local')->path($export->file_path), $export->file_name);
    }
}
