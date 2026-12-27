<?php

namespace App\Console\Commands;

use App\Services\Billing\InvoiceService;
use Illuminate\Console\Command;

class GenerateMonthlyInvoicesCommand extends Command
{
    protected $signature = 'billing:generate-monthly-invoices
                            {--period= : Billing period in YYYY-MM format (defaults to previous month)}
                            {--draft : Generate as draft instead of issuing immediately}';

    protected $description = 'Generate monthly postpaid usage invoices for all companies with unbilled collections and mark overdue invoices.';

    public function handle(InvoiceService $invoiceService): int
    {
        $period = $this->option('period') ?: now()->subMonthNoOverflow()->format('Y-m');
        $issueImmediately = ! $this->option('draft');

        $invoices = $invoiceService->generateMonthlyInvoicesForPeriod($period, null, $issueImmediately);
        $overdueCount = $invoiceService->markOverdueInvoices();

        $this->info("Billing period {$period}: generated/checked " . count($invoices) . " invoice(s). Marked {$overdueCount} overdue invoice(s).");

        return self::SUCCESS;
    }
}
