<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Invoice;
use App\Services\Billing\BillingService;
use App\Services\Billing\InvoicePdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BillingController extends Controller
{
    public function index(Request $request, BillingService $billingService): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $summary = $billingService->currentMonthSummary($company);
        $companyBillingSetting = $company->getOrCreateBillingSetting();

        $usageQuery = $company->usageRecords()
            ->with(['user', 'carrier', 'collectionJob'])
            ->latest('created_at');

        if ($from = $request->query('from')) {
            $usageQuery->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $usageQuery->whereDate('created_at', '<=', $to);
        }
        if ($userId = $request->query('user_id')) {
            $usageQuery->where('user_id', (int) $userId);
        }
        if ($status = $request->query('status')) {
            $usageQuery->where('status', $status);
        }
        if ($carrierQ = trim((string) $request->query('carrier_q'))) {
            $usageQuery->whereHas('carrier', function ($q) use ($carrierQ) {
                $q->where('legal_name', 'like', "%{$carrierQ}%")
                    ->orWhere('usdot_number', 'like', "%{$carrierQ}%")
                    ->orWhere('mc_number', 'like', "%{$carrierQ}%");
            });
        }

        $notifications = $company->billingNotifications()->latest('created_at')->limit(10)->get();
        $recentInvoices = $company->billingInvoices()->latest('billing_period')->limit(5)->get();

        return view('company.billing.index', compact(
            'company',
            'summary',
            'companyBillingSetting',
            'notifications',
            'recentInvoices'
        ));
    }

    public function invoices(Request $request): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $summary = app(BillingService::class)->currentMonthSummary($company);
        $invoices = $company->billingInvoices()->with('payments')->latest('billing_period')->paginate(20);

        return view('company.billing.invoices', compact('company', 'summary', 'invoices'));
    }

    public function usage(Request $request, BillingService $billingService): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        $summary = $billingService->currentMonthSummary($company);

        $usageQuery = $company->usageRecords()
            ->with(['user', 'carrier', 'collectionJob'])
            ->latest('created_at');

        if ($from = $request->query('from')) {
            $usageQuery->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $usageQuery->whereDate('created_at', '<=', $to);
        }
        if ($userId = $request->query('user_id')) {
            $usageQuery->where('user_id', (int) $userId);
        }
        if ($status = $request->query('status')) {
            $usageQuery->where('status', $status);
        }
        if ($carrierQ = trim((string) $request->query('carrier_q'))) {
            $usageQuery->whereHas('carrier', function ($q) use ($carrierQ) {
                $q->where('legal_name', 'like', "%{$carrierQ}%")
                    ->orWhere('usdot_number', 'like', "%{$carrierQ}%")
                    ->orWhere('mc_number', 'like', "%{$carrierQ}%");
            });
        }

        $usageRecords = $usageQuery->paginate(25)->withQueryString();
        $teamMembers = $company->users()->orderBy('name')->get(['users.id', 'users.name']);

        return view('company.billing.usage', compact('company', 'summary', 'usageRecords', 'teamMembers'));
    }

    public function showInvoice(Request $request, Invoice $invoice): View
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($invoice->company_id === $company->id, 403);

        $invoice->load(['items', 'payments', 'adjustments', 'company']);

        return view('company.billing.invoice', compact('company', 'invoice'));
    }

    public function downloadPdf(Request $request, Invoice $invoice, InvoicePdfService $pdfService): Response
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');
        abort_unless($invoice->company_id === $company->id, 403);

        return $pdfService->download($invoice);
    }

    public function updateSpendingLimit(Request $request): RedirectResponse
    {
        /** @var Company $company */
        $company = $request->attributes->get('company');

        $validated = $request->validate([
            'monthly_spending_limit' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'alert_threshold_80' => ['nullable', 'boolean'],
            'alert_threshold_100' => ['nullable', 'boolean'],
        ]);

        $setting = $company->getOrCreateBillingSetting();
        $old = $setting->only(['monthly_spending_limit', 'alert_threshold_80', 'alert_threshold_100']);

        $setting->update([
            'monthly_spending_limit' => $validated['monthly_spending_limit'] !== null && $validated['monthly_spending_limit'] !== ''
                ? number_format((float) $validated['monthly_spending_limit'], 2, '.', '')
                : null,
            'alert_threshold_80' => $request->boolean('alert_threshold_80'),
            'alert_threshold_100' => $request->boolean('alert_threshold_100'),
        ]);

        AuditLog::record('company.spending_limit_updated', $request->user()->id, $company->id, $setting, $old, $setting->only(['monthly_spending_limit', 'alert_threshold_80', 'alert_threshold_100']));

        return back()->with('success', 'Monthly spending limit and alert settings updated.');
    }
}
