<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BillingAdjustment;
use App\Models\BillingSetting;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\UsageRecord;
use App\Services\Billing\BillingService;
use App\Services\Billing\InvoicePdfService;
use App\Services\Billing\InvoiceService;
use App\Services\Billing\Money;
use App\Services\Billing\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBillingController extends Controller
{
    public function index(Request $request): View
    {
        $setting = BillingSetting::current();
        $currentPeriod = now()->format('Y-m');

        $totalCollections = (int) UsageRecord::where('status', '!=', 'void')->sum('quantity');
        $currentMonthCollections = (int) UsageRecord::where('billing_period', $currentPeriod)->where('status', '!=', 'void')->sum('quantity');
        $currentMonthUsageMicro = Money::toMicro((string) UsageRecord::where('billing_period', $currentPeriod)->where('status', '!=', 'void')->sum('total_amount'));

        $grossBilledMicro = Money::toMicro((string) Invoice::where('status', '!=', 'void')->sum('total_amount'));
        $collectedCashMicro = Money::toMicro((string) Payment::where('status', 'completed')->sum('amount'));
        $outstandingMicro = Money::toMicro((string) Invoice::whereIn('status', ['issued', 'partially_paid', 'overdue'])->sum('outstanding_balance'));
        $overdueCount = Invoice::where('status', 'overdue')->count();
        $paidCount = Invoice::where('status', 'paid')->count();

        $activeBillingCompanies = UsageRecord::where('billing_period', $currentPeriod)->distinct('company_id')->count('company_id');
        $avgRevMicro = $activeBillingCompanies > 0 ? (int) round($currentMonthUsageMicro / $activeBillingCompanies) : 0;

        $analytics = [
            'total_collections' => $totalCollections,
            'current_month_collections' => $currentMonthCollections,
            'current_month_usage' => Money::formatDecimal($currentMonthUsageMicro, 2),
            'gross_billed' => Money::formatDecimal($grossBilledMicro, 2),
            'collected_cash' => Money::formatDecimal($collectedCashMicro, 2),
            'outstanding_receivables' => Money::formatDecimal($outstandingMicro, 2),
            'overdue_count' => $overdueCount,
            'paid_count' => $paidCount,
            'avg_revenue_per_company' => Money::formatDecimal($avgRevMicro, 2),
        ];

        // 14-day daily usage trend
        $dailyStart = Carbon::now()->subDays(13)->startOfDay();
        $dailyRecords = UsageRecord::where('created_at', '>=', $dailyStart)
            ->where('status', '!=', 'void')
            ->get(['quantity', 'total_amount', 'created_at']);

        $dailyTrend = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dayRecs = $dailyRecords->filter(fn ($r) => $r->created_at?->format('Y-m-d') === $key);
            $dailyTrend[] = [
                'label' => $day->format('M d'),
                'collections' => (int) $dayRecs->sum('quantity'),
                'usage' => round((float) $dayRecs->sum('total_amount'), 2),
            ];
        }

        // 6-month revenue trend
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $p = $m->format('Y-m');
            $usageSum = (float) UsageRecord::where('billing_period', $p)->where('status', '!=', 'void')->sum('total_amount');
            $billedSum = (float) Invoice::where('billing_period', $p)->where('status', '!=', 'void')->sum('total_amount');
            $paidSum = (float) Payment::whereYear('payment_date', $m->year)->whereMonth('payment_date', $m->month)->where('status', 'completed')->sum('amount');

            $monthlyTrend[] = [
                'label' => $m->format('M Y'),
                'period' => $m->format('M Y'),
                'usage' => round($usageSum, 2),
                'billed' => round($billedSum, 2),
                'collected' => round($paidSum, 2),
            ];
        }

        // Companies summary with search/status filter
        $companiesQuery = Company::with('billingSetting')
            ->withCount(['usageRecords as month_collections_count' => fn ($q) => $q->where('billing_period', $currentPeriod)->where('status', '!=', 'void')])
            ->withSum(['usageRecords as month_usage_sum' => fn ($q) => $q->where('billing_period', $currentPeriod)->where('status', '!=', 'void')], 'total_amount')
            ->withSum(['billingInvoices as outstanding_sum' => fn ($q) => $q->whereIn('status', ['issued', 'partially_paid', 'overdue'])], 'outstanding_balance');

        if ($companySearch = trim((string) $request->query('company_q'))) {
            $companiesQuery->where('name', 'like', "%{$companySearch}%");
        }

        if ($billingStatus = $request->query('billing_status')) {
            if ($billingStatus === 'suspended') {
                $companiesQuery->whereHas('billingSetting', fn ($q) => $q->where('billing_status', 'suspended'));
            } elseif ($billingStatus === 'active') {
                $companiesQuery->where(function ($q) {
                    $q->whereDoesntHave('billingSetting')
                        ->orWhereHas('billingSetting', fn ($sub) => $sub->where('billing_status', 'active'));
                });
            }
        }

        $companies = $companiesQuery->orderByDesc('month_usage_sum')
            ->orderByDesc('outstanding_sum')
            ->limit(25)
            ->get();

        $recentPayments = Payment::with(['company', 'invoice'])
            ->where('status', 'completed')
            ->latest('payment_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.billing.index', compact(
            'setting',
            'analytics',
            'dailyTrend',
            'monthlyTrend',
            'companies',
            'recentPayments',
            'currentPeriod'
        ));
    }

    public function invoices(Request $request): View
    {
        $setting = BillingSetting::current();

        $invoiceStats = [
            'total_count' => Invoice::count(),
            'issued_count' => Invoice::whereIn('status', ['issued', 'partially_paid'])->count(),
            'paid_count' => Invoice::where('status', 'paid')->count(),
            'overdue_count' => Invoice::where('status', 'overdue')->count(),
            'collected_total' => Money::formatDecimal(Money::toMicro((string) Payment::where('status', 'completed')->sum('amount')), 2),
            'outstanding_total' => Money::formatDecimal(Money::toMicro((string) Invoice::whereIn('status', ['issued', 'partially_paid', 'overdue'])->sum('outstanding_balance')), 2),
        ];

        $invQuery = Invoice::with('company')->latest('billing_period')->latest('id');

        if ($status = $request->query('status')) {
            $invQuery->where('status', $status);
        }
        if ($period = trim((string) $request->query('period'))) {
            $invQuery->where('billing_period', $period);
        }
        if ($q = trim((string) $request->query('q'))) {
            $invQuery->where(function ($sub) use ($q) {
                $sub->where('invoice_number', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        $invoices = $invQuery->paginate(20)->withQueryString();

        return view('admin.billing.invoices', compact('setting', 'invoices', 'invoiceStats'));
    }

    public function settings(): View
    {
        $setting = BillingSetting::current();
        $recentChanges = AuditLog::with('user')
            ->where('action', 'admin.billing_settings_updated')
            ->latest('created_at')
            ->limit(6)
            ->get();

        return view('admin.billing.settings', compact('setting', 'recentChanges'));
    }

    public function usageRecords(Request $request): View
    {
        $usageStats = [
            'total_records' => UsageRecord::where('status', '!=', 'void')->count(),
            'unbilled_usd' => Money::formatDecimal(Money::toMicro((string) UsageRecord::where('status', 'unbilled')->sum('total_amount')), 2),
            'invoiced_usd' => Money::formatDecimal(Money::toMicro((string) UsageRecord::where('status', 'invoiced')->sum('total_amount')), 2),
            'current_month_count' => UsageRecord::where('billing_period', now()->format('Y-m'))->where('status', '!=', 'void')->count(),
        ];

        $query = UsageRecord::with(['company', 'user', 'carrier', 'invoice'])->latest('created_at');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($period = trim((string) $request->query('period'))) {
            $query->where('billing_period', $period);
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('carrier', fn ($c) => $c->where('legal_name', 'like', "%{$q}%")->orWhere('usdot_number', 'like', "%{$q}%"));
            });
        }

        $records = $query->paginate(25)->withQueryString();

        return view('admin.billing.usage', compact('usageStats', 'records'));
    }

    public function payments(Request $request): View
    {
        $paymentStats = [
            'total_count' => Payment::where('status', 'completed')->count(),
            'total_collected' => Money::formatDecimal(Money::toMicro((string) Payment::where('status', 'completed')->sum('amount')), 2),
            'month_collected' => Money::formatDecimal(Money::toMicro((string) Payment::where('status', 'completed')->whereYear('payment_date', now()->year)->whereMonth('payment_date', now()->month)->sum('amount')), 2),
            'pending_receivables' => Money::formatDecimal(Money::toMicro((string) Invoice::whereIn('status', ['issued', 'partially_paid', 'overdue'])->sum('outstanding_balance')), 2),
        ];

        $query = Payment::with(['company', 'invoice', 'recordedByUser'])->latest('payment_date')->latest('id');

        if ($method = $request->query('method')) {
            $query->where('payment_method', $method);
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('payment_reference', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        $payments = $query->paginate(25)->withQueryString();

        return view('admin.billing.payments', compact('paymentStats', 'payments'));
    }

    public function showCompany(Company $company, BillingService $billingService): View
    {
        $summary = $billingService->currentMonthSummary($company);
        $companyBillingSetting = $company->getOrCreateBillingSetting();
        $globalSetting = BillingSetting::current();

        $usageRecords = $company->usageRecords()
            ->with(['user', 'carrier'])
            ->latest('created_at')
            ->paginate(20);

        $invoices = $company->billingInvoices()->with('payments')->latest('billing_period')->get();
        $adjustments = $company->billingAdjustments()->with('createdByUser')->latest()->limit(20)->get();

        return view('admin.billing.company', compact(
            'company',
            'summary',
            'companyBillingSetting',
            'globalSetting',
            'usageRecords',
            'invoices',
            'adjustments'
        ));
    }

    public function showInvoice(Invoice $invoice): View
    {
        $invoice->load(['company', 'items', 'payments.recordedByUser', 'adjustments.createdByUser']);

        return view('admin.billing.invoice', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice, InvoicePdfService $pdfService): Response
    {
        return $pdfService->download($invoice);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'standard_collection_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'currency' => ['required', 'string', 'size:3'],
            'invoice_due_days' => ['required', 'integer', 'min:1', 'max:90'],
            'tax_rate_percent' => ['required', 'numeric', 'min:0', 'max:50'],
            'default_max_outstanding_balance' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ]);

        $current = BillingSetting::current();
        $old = [
            'standard_collection_rate' => $current->standard_collection_rate,
            'invoice_due_days' => $current->invoice_due_days,
            'tax_rate_percent' => $current->tax_rate_percent,
        ];

        $model = BillingSetting::findOrFail($current->id);
        $model->update([
            'standard_collection_rate' => number_format((float) $validated['standard_collection_rate'], 5, '.', ''),
            'currency' => strtoupper($validated['currency']),
            'invoice_due_days' => (int) $validated['invoice_due_days'],
            'tax_rate_percent' => number_format((float) $validated['tax_rate_percent'], 2, '.', ''),
            'default_max_outstanding_balance' => ($validated['default_max_outstanding_balance'] ?? null) !== null && ($validated['default_max_outstanding_balance'] ?? '') !== ''
                ? number_format((float) $validated['default_max_outstanding_balance'], 2, '.', '')
                : null,
            'updated_by' => $request->user()->id,
        ]);

        BillingSetting::clearCache();

        AuditLog::record('admin.billing_settings_updated', $request->user()->id, null, $model, $old, $model->only([
            'standard_collection_rate',
            'currency',
            'invoice_due_days',
            'tax_rate_percent',
            'default_max_outstanding_balance',
        ]));

        return back()->with('success', 'Global CARRIERNEX billing rate and terms updated for future collections.');
    }

    public function generateInvoices(Request $request, InvoiceService $invoiceService): RedirectResponse
    {
        $validated = $request->validate([
            'billing_period' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'as_draft' => ['nullable', 'boolean'],
            'regenerate_draft' => ['nullable', 'boolean'],
        ]);

        $issueImmediately = ! $request->boolean('as_draft');
        $regenerateDraft = $request->boolean('regenerate_draft');

        if (! empty($validated['company_id'])) {
            $company = Company::findOrFail($validated['company_id']);
            $invoice = $invoiceService->generateMonthlyInvoiceForCompany(
                $company,
                $validated['billing_period'],
                $request->user()->id,
                $issueImmediately,
                $regenerateDraft
            );

            return back()->with('success', $invoice
                ? "Invoice {$invoice->invoice_number} ({$invoice->status}) processed for {$company->name}."
                : "No unbilled usage found for {$company->name} in {$validated['billing_period']}.");
        }

        $invoices = $invoiceService->generateMonthlyInvoicesForPeriod(
            $validated['billing_period'],
            $request->user()->id,
            $issueImmediately
        );
        $overdue = $invoiceService->markOverdueInvoices();

        return back()->with('success', 'Generated/verified '.count($invoices)." invoice(s) for {$validated['billing_period']}. Marked {$overdue} overdue.");
    }

    public function issueInvoice(Request $request, Invoice $invoice, InvoiceService $invoiceService): RedirectResponse
    {
        $invoiceService->issueInvoice($invoice, $request->user()->id);

        return back()->with('success', "Invoice {$invoice->invoice_number} issued.");
    }

    public function recordPayment(Request $request, Invoice $invoice, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_reference' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:manual,bank_transfer,ach,card,check'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $payment = $paymentService->recordPayment($invoice, $validated, $request->user()->id);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Recorded payment {$payment->payment_reference} (\${$payment->amount}).");
    }

    public function recordAdjustment(Request $request, Company $company, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_id' => ['nullable', 'integer'],
            'adjustment_type' => ['required', 'in:credit,refund,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $paymentService->recordAdjustment($company, $validated, $request->user()->id);

        return back()->with('success', 'Billing adjustment recorded and audited.');
    }

    public function updateCompanyLimits(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'monthly_spending_limit' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'max_outstanding_balance' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ]);

        $setting = $company->getOrCreateBillingSetting();
        $setting->update([
            'monthly_spending_limit' => ($validated['monthly_spending_limit'] ?? null) !== null && ($validated['monthly_spending_limit'] ?? '') !== ''
                ? number_format((float) $validated['monthly_spending_limit'], 2, '.', '')
                : null,
            'max_outstanding_balance' => ($validated['max_outstanding_balance'] ?? null) !== null && ($validated['max_outstanding_balance'] ?? '') !== ''
                ? number_format((float) $validated['max_outstanding_balance'], 2, '.', '')
                : null,
        ]);

        AuditLog::record('admin.company_billing_limits_updated', $request->user()->id, $company->id, $setting);

        return back()->with('success', "Updated billing limits for {$company->name}.");
    }

    public function suspendCompanyBilling(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $setting = $company->getOrCreateBillingSetting();
        $setting->update([
            'billing_status' => 'suspended',
            'suspension_reason' => $validated['reason'] ?? 'Billing access suspended by administrator.',
            'suspended_at' => now(),
        ]);

        AuditLog::record('admin.company_billing_suspended', $request->user()->id, $company->id, $setting);

        return back()->with('success', "Billing access suspended for {$company->name}.");
    }

    public function activateCompanyBilling(Request $request, Company $company): RedirectResponse
    {
        $setting = $company->getOrCreateBillingSetting();
        $setting->update([
            'billing_status' => 'active',
            'suspension_reason' => null,
            'suspended_at' => null,
        ]);

        AuditLog::record('admin.company_billing_activated', $request->user()->id, $company->id, $setting);

        return back()->with('success', "Billing access reactivated for {$company->name}.");
    }

    public function export(): StreamedResponse
    {
        $filename = 'carriernex-billing-report-'.now()->format('Ymd-His').'.csv';
        $invoices = Invoice::with('company')->latest('billing_period')->get();

        return response()->streamDownload(function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice #', 'Company', 'Billing Period', 'Collections', 'Subtotal', 'Tax', 'Total', 'Paid', 'Outstanding', 'Status', 'Issue Date', 'Due Date']);

            foreach ($invoices as $inv) {
                fputcsv($handle, [
                    $inv->invoice_number,
                    $inv->company?->name ?? 'N/A',
                    $inv->billing_period,
                    $inv->total_collections,
                    $inv->subtotal,
                    $inv->tax_amount,
                    $inv->total_amount,
                    $inv->amount_paid,
                    $inv->outstanding_balance,
                    $inv->status,
                    $inv->issue_date?->toDateString() ?? '',
                    $inv->due_date?->toDateString() ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
