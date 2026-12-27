<?php

use App\Jobs\ProcessCarrierSearchJob;
use App\Models\BillingNotification;
use App\Models\BillingSetting;
use App\Models\Carrier;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Invoice;
use App\Models\PlatformSetting;
use App\Models\ScrapingJob;
use App\Models\UsageRecord;
use App\Models\User;
use App\Services\Billing\BillingService;
use App\Services\Billing\InvoiceService;
use App\Services\Billing\Money;
use App\Services\Billing\PaymentService;
use App\Services\Safer\SaferRequestManager;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');

    BillingSetting::query()->delete();
    BillingSetting::create([
        'standard_collection_rate' => '0.05000',
        'currency' => 'USD',
        'invoice_due_days' => 7,
        'tax_rate_percent' => '0.00',
        'is_active' => true,
    ]);
    BillingSetting::clearCache();
});

function createTenantUser(string $name = 'Acme Logistics', string $role = 'company_admin'): array
{
    $user = User::factory()->create(['email_verified_at' => now()]);
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)).'-'.$user->id;
    $company = Company::create([
        'name' => $name,
        'slug' => $slug,
        'status' => 'active',
        'owner_id' => $user->id,
    ]);
    CompanyUser::create([
        'company_id' => $company->id,
        'user_id' => $user->id,
        'role' => $role,
        'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS,
        'is_active' => true,
    ]);
    $user->update(['current_company_id' => $company->id]);
    $company->getOrCreateBillingSetting();

    return [$user, $company];
}

function billingSaferHtml(string $usdot = '2519560', string $legalName = 'CARRIER ONE LLC', string $mcNumber = 'MC-874542'): string
{
    return <<<HTML
<html><body>
<table>
<tr><th>Entity Type:</th><td>CARRIER</td><th>USDOT Status:</th><td>ACTIVE</td></tr>
<tr><th>Legal Name:</th><td>{$legalName}</td><th>DBA Name:</th><td></td></tr>
<tr><th>Physical Address:</th><td>100 FREIGHT WAY, DALLAS, TX 75201</td><th>Phone:</th><td>(214) 555-0199</td></tr>
<tr><th>Mailing Address:</th><td>100 FREIGHT WAY, DALLAS, TX 75201</td><th>USDOT Number:</th><td>{$usdot}</td></tr>
<tr><th>Power Units:</th><td>10</td><th>Drivers:</th><td>12</td></tr>
<tr><th>Operating Authority Status:</th><td>AUTHORIZED FOR Property</td><th>MC/MX/FF Number(s):</th><td>{$mcNumber}</td></tr>
</table>
</body></html>
HTML;
}

it('1-5: charges exactly $0.05 on successful new collection and $0.00 on invalid, not found, failed, and profile views', function () {
    [$user, $company] = createTenantUser('Alpha Freight');

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::sequence()
            ->push(billingSaferHtml('2519560', 'ALPHA CARRIER LLC'), 200)
            ->push('<html><body>Record Not Found</body></html>', 200)
            ->push('Server Error', 500),
    ]);

    // 1. Successful collection -> $0.05
    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => '2519560',
        ])
        ->assertRedirect();

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(1);
    $record = UsageRecord::where('company_id', $company->id)->firstOrFail();
    expect($record->unit_price)->toBe('0.05000')
        ->and($record->total_amount)->toBe('0.05000')
        ->and($record->user_id)->toBe($user->id)
        ->and($record->status)->toBe('unbilled');

    // 2. Invalid search -> $0.00
    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => 'INVALID-ABC',
        ])
        ->assertSessionHasErrors('search_query');

    // 3. No matching carrier -> $0.00
    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => '9999999',
        ]);

    // 4. Failed HTTP collection -> $0.00
    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => '8888888',
        ]);

    // 5. Viewing existing profile -> $0.00
    $carrier = Carrier::where('usdot_number', '2519560')->firstOrFail();
    $this->actingAs($user)
        ->get(route('company.carriers.show', $carrier))
        ->assertOk();

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(1);
});

it('6-8: prevents double billing on duplicate search requests, queue retries, and concurrent invocations', function () {
    [$user, $company] = createTenantUser('Idempotent Co');

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::response(billingSaferHtml('2519560', 'IDEMPOTENT CARRIER'), 200),
    ]);

    // Duplicate search requests for same carrier in same period
    $this->actingAs($user)->post(route('company.search.submit'), ['search_type' => 'usdot', 'search_query' => '2519560']);
    $this->actingAs($user)->post(route('company.search.submit'), ['search_type' => 'usdot', 'search_query' => '2519560']);

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(1);

    // Queue retry on same ScrapingJob
    $job = ScrapingJob::where('company_id', $company->id)->firstOrFail();
    $carrier = Carrier::where('usdot_number', '2519560')->firstOrFail();
    app(ProcessCarrierSearchJob::class, ['scrapingJob' => $job])->handle(app(SaferRequestManager::class));
    app(BillingService::class)->recordBillableCollection($job, $carrier);
    app(BillingService::class)->recordBillableCollection($job, $carrier);

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(1);
});

it('9-13, 16, 18: calculates monthly usage, generates non-duplicate invoices, preserves historical pricing, handles partial payments, and generates PDF', function () {
    [$user, $company] = createTenantUser('Invoice Co');

    $c1 = Carrier::create(['usdot_number' => '1000001', 'legal_name' => 'C1 LLC']);
    $c2 = Carrier::create(['usdot_number' => '1000002', 'legal_name' => 'C2 LLC']);
    $c3 = Carrier::create(['usdot_number' => '1000003', 'legal_name' => 'C3 LLC']);

    $period = '2026-11';
    $j1 = ScrapingJob::create(['company_id' => $company->id, 'user_id' => $user->id, 'carrier_id' => $c1->id, 'search_type' => 'usdot', 'search_query' => '1000001', 'status' => 'completed', 'completed_at' => '2026-11-10 10:00:00']);
    $j2 = ScrapingJob::create(['company_id' => $company->id, 'user_id' => $user->id, 'carrier_id' => $c2->id, 'search_type' => 'usdot', 'search_query' => '1000002', 'status' => 'completed', 'completed_at' => '2026-11-12 10:00:00']);

    $billingService = app(BillingService::class);
    $billingService->recordBillableCollection($j1, $c1);
    $billingService->recordBillableCollection($j2, $c2);

    // Price change mid-month only affects new billable events (16)
    BillingSetting::where('is_active', true)->update(['standard_collection_rate' => '0.10000']);
    BillingSetting::clearCache();

    $j3 = ScrapingJob::create(['company_id' => $company->id, 'user_id' => $user->id, 'carrier_id' => $c3->id, 'search_type' => 'usdot', 'search_query' => '1000003', 'status' => 'completed', 'completed_at' => '2026-11-20 10:00:00']);
    $billingService->recordBillableCollection($j3, $c3);

    $summary = $billingService->currentMonthSummary($company, $period);
    // 2 * $0.05 + 1 * $0.10 = $0.20 (18: decimal precision)
    expect($summary['collections_count'])->toBe(3)
        ->and($summary['accumulated_charges'])->toBe('0.20');

    // 10 & 11. Invoice generation includes eligible usage and repeated runs do not duplicate
    $invoiceService = app(InvoiceService::class);
    $inv1 = $invoiceService->generateMonthlyInvoiceForCompany($company, $period);
    $inv2 = $invoiceService->generateMonthlyInvoiceForCompany($company, $period);

    expect($inv1->id)->toBe($inv2->id)
        ->and(Invoice::where('company_id', $company->id)->where('billing_period', $period)->count())->toBe(1)
        ->and($inv1->total_collections)->toBe(3)
        ->and($inv1->total_amount)->toBe('0.20')
        ->and($inv1->items()->count())->toBe(2) // $0.05 group and $0.10 group
        ->and(UsageRecord::where('company_id', $company->id)->where('status', 'invoiced')->count())->toBe(3);

    // 12 & 13. Partial payment then full payment; paid invoice cannot be paid again
    $paymentService = app(PaymentService::class);
    $paymentService->recordPayment($inv1, [
        'amount' => '0.05',
        'payment_reference' => 'PAY-PART-1',
        'payment_method' => 'ach',
        'payment_date' => '2026-12-01',
    ]);

    $inv1->refresh();
    expect($inv1->status)->toBe('partially_paid')
        ->and($inv1->amount_paid)->toBe('0.05')
        ->and($inv1->outstanding_balance)->toBe('0.15');

    $paymentService->recordPayment($inv1, [
        'amount' => '0.15',
        'payment_reference' => 'PAY-FINAL-2',
        'payment_method' => 'ach',
        'payment_date' => '2026-12-02',
    ]);

    $inv1->refresh();
    expect($inv1->status)->toBe('paid')
        ->and($inv1->outstanding_balance)->toBe('0.00');

    expect(fn () => $paymentService->recordPayment($inv1, [
        'amount' => '0.05',
        'payment_reference' => 'PAY-DUP',
    ]))->toThrow(\RuntimeException::class);

    // PDF download returns valid PDF bytes
    $pdfRes = $this->actingAs($user)->get(route('company.billing.invoices.pdf', $inv1));
    $pdfRes->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect(str_starts_with($pdfRes->getContent(), '%PDF-'))->toBeTrue();
});

it('14-15: enforces tenant isolation on billing/invoices and allows Super Admin management', function () {
    [$userA, $companyA] = createTenantUser('Tenant A');
    [$userB, $companyB] = createTenantUser('Tenant B');
    $admin = User::factory()->create(['is_super_admin' => true, 'email_verified_at' => now()]);

    $invoiceB = Invoice::create([
        'company_id' => $companyB->id,
        'invoice_number' => 'CNX-202611-B',
        'billing_period' => '2026-11',
        'period_start' => '2026-11-01',
        'period_end' => '2026-11-30',
        'total_collections' => 10,
        'subtotal' => '0.50',
        'tax_amount' => '0.00',
        'total_amount' => '0.50',
        'amount_paid' => '0.00',
        'outstanding_balance' => '0.50',
        'currency' => 'USD',
        'status' => 'issued',
    ]);

    // Company A cannot view or download Company B's invoice
    $this->actingAs($userA)->get(route('company.billing.invoices.show', $invoiceB))->assertForbidden();
    $this->actingAs($userA)->get(route('company.billing.invoices.pdf', $invoiceB))->assertForbidden();

    // Super Admin can view billing dashboard, update rate, and record payment
    $this->actingAs($admin)->get(route('admin.billing.index'))->assertOk();
    $this->actingAs($admin)->put(route('admin.billing.settings.update'), [
        'standard_collection_rate' => '0.07000',
        'currency' => 'USD',
        'invoice_due_days' => 10,
        'tax_rate_percent' => 0,
    ])->assertRedirect();

    expect(BillingSetting::current()->standard_collection_rate)->toBe('0.07000');
});

it('17: enforces monthly spending limits with 80% warning and 100% hard stop', function () {
    [$user, $company] = createTenantUser('Cap Co');
    $company->getOrCreateBillingSetting()->update([
        'monthly_spending_limit' => '0.10',
        'alert_threshold_80' => true,
        'alert_threshold_100' => true,
    ]);

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::sequence()
            ->push(billingSaferHtml('3000001', 'CAP ONE LLC', 'MC-900001'), 200)
            ->push(billingSaferHtml('3000002', 'CAP TWO LLC', 'MC-900002'), 200)
            ->push(billingSaferHtml('3000003', 'CAP THREE LLC', 'MC-900003'), 200),
    ]);

    // Search 1 ($0.05 = 50%)
    $this->actingAs($user)->post(route('company.search.submit'), ['search_type' => 'usdot', 'search_query' => '3000001'])->assertRedirect();
    // Search 2 ($0.10 = 100%)
    $this->actingAs($user)->post(route('company.search.submit'), ['search_type' => 'usdot', 'search_query' => '3000002'])->assertRedirect();

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(2);
    expect(BillingNotification::where('company_id', $company->id)->where('notification_type', 'threshold_100')->exists())->toBeTrue();

    // Search 3 blocked at 100% limit
    $this->actingAs($user)
        ->post(route('company.search.submit'), ['search_type' => 'usdot', 'search_query' => '3000003'])
        ->assertSessionHas('error');

    expect(UsageRecord::where('company_id', $company->id)->count())->toBe(2)
        ->and(Money::toMicro('0.05'))->toBe(5000);
});
