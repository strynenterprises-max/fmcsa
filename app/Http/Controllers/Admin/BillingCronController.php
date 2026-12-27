<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use App\Services\Billing\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingCronController extends Controller
{
    public function generateInvoices(Request $request, InvoiceService $invoiceService): JsonResponse
    {
        $configuredSecret = (string) PlatformSetting::getValue('billing_cron_secret', '');
        $providedSecret = (string) $request->header('X-Billing-Cron-Secret', '');

        if ($configuredSecret === '' || ! hash_equals($configuredSecret, $providedSecret)) {
            abort(403, 'Invalid or unconfigured billing cron secret.');
        }

        $period = $request->input('period') ?: now()->subMonthNoOverflow()->format('Y-m');
        $invoices = $invoiceService->generateMonthlyInvoicesForPeriod($period, null, true);
        $overdueCount = $invoiceService->markOverdueInvoices();

        return response()->json([
            'status' => 'ok',
            'billing_period' => $period,
            'invoices_processed' => count($invoices),
            'marked_overdue' => $overdueCount,
        ]);
    }
}
