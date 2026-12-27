<?php

use App\Models\Carrier;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\PlatformSetting;
use App\Models\ScrapingJob;
use App\Models\User;
use App\Services\Subscription\SubscriptionService;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');
});

function sampleSaferHtml(string $powerUnits = '12', string $legalName = 'RELIABLE TRANSIT LLC'): string
{
    return <<<HTML
<html><body>
<table>
<tr><th>Entity Type:</th><td>CARRIER</td><th>USDOT Status:</th><td>ACTIVE</td></tr>
<tr><th>Legal Name:</th><td>{$legalName}</td><th>DBA Name:</th><td>RELIABLE LOGISTICS</td></tr>
<tr><th>Physical Address:</th><td>123 MAIN ST, DALLAS, TX 75201</td><th>Phone:</th><td>(214) 555-0100</td></tr>
<tr><th>Mailing Address:</th><td>PO BOX 100, DALLAS, TX 75201</td><th>USDOT Number:</th><td>2519560</td></tr>
<tr><th>Power Units:</th><td>{$powerUnits}</td><th>Drivers:</th><td>0</td></tr>
<tr><th>Non-CMV Units:</th><td></td><th>DUNS Number:</th><td>--</td></tr>
<tr><th>Operating Authority Status:</th><td>AUTHORIZED FOR Property</td><th>MC/MX/FF Number(s):</th><td>MC-874542</td></tr>
<tr><th>MCS-150 Form Date:</th><td>03/15/2025</td><th>MCS-150 Mileage (Year):</th><td>1,250,000 (2024)</td></tr>
</table>
<table>
<caption>Operation Classification:</caption>
<tr><td>X</td><td>Auth. For Hire</td><td></td><td>Exempt For Hire</td><td></td><td>Private(Property)</td></tr>
</table>
<table>
<caption>Carrier Operation:</caption>
<tr><td>X</td><td>Interstate</td><td></td><td>Intrastate Only (HM)</td></tr>
</table>
<table>
<caption>Cargo Carried:</caption>
<tr><td>X</td><td>General Freight</td><td>X</td><td>Refrigerated Food</td><td></td><td>Household Goods</td></tr>
</table>
<table>
<caption>US Inspection results for 24 months prior to: 12/01/2026</caption>
<tr><th>Inspection Type</th><th>Vehicle</th><th>Driver</th><th>Hazmat</th><th>IEP</th></tr>
<tr><td>Inspections</td><td>10</td><td>8</td><td>0</td><td>0</td></tr>
<tr><td>Out of Service</td><td>2</td><td>0</td><td>0</td><td>0</td></tr>
<tr><td>Out of Service %</td><td>20.0%</td><td>0.0%</td><td>0%</td><td>0%</td></tr>
<tr><td>Nat'l Average %</td><td>22.26%</td><td>6.67%</td><td>4.44%</td><td>N/A</td></tr>
</table>
<table>
<caption>US Crash results for 24 months prior to: 12/01/2026</caption>
<tr><th>Type</th><th>Fatal</th><th>Injury</th><th>Tow</th><th>Total</th></tr>
<tr><td>Crashes</td><td>0</td><td>1</td><td>0</td><td>1</td></tr>
</table>
<table>
<caption>Safety Rating</caption>
<tr><th>Rating Date:</th><td>05/10/2022</td><th>Review Date:</th><td>04/01/2022</td></tr>
<tr><th>Rating:</th><td>Satisfactory</td><th>Type:</th><td>Compliance Review</td></tr>
</table>
</body></html>
HTML;
}

it('searches SAFER, parses full snapshot distinguishing null vs zero, and preserves snapshot history on refresh', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $company = Company::create(['name' => 'Search Co', 'slug' => 'search-co', 'status' => 'active', 'owner_id' => $user->id]);
    CompanyUser::create(['company_id' => $company->id, 'user_id' => $user->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $user->update(['current_company_id' => $company->id]);
    app(SubscriptionService::class)->assignDefaultTrial($company);

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::sequence()
            ->push(sampleSaferHtml('12', 'RELIABLE TRANSIT LLC'), 200)
            ->push(sampleSaferHtml('15', 'RELIABLE TRANSIT LLC'), 200),
    ]);

    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'mc_mx',
            'search_query' => 'MC-874542',
        ])
        ->assertRedirect();

    $carrier = Carrier::where('usdot_number', '2519560')->firstOrFail();
    $snap1 = $carrier->latestSnapshot;

    expect($carrier->legal_name)->toBe('RELIABLE TRANSIT LLC')
        ->and($carrier->mc_number)->toBe('MC-874542')
        ->and($carrier->physical_state)->toBe('TX')
        ->and($snap1->power_units)->toBe(12)
        ->and($snap1->drivers)->toBe(0) // zero preserved!
        ->and($snap1->non_cmv_units)->toBeNull() // missing preserved as null!
        ->and($snap1->operation_classifications['Authorized for Hire'])->toBeTrue()
        ->and($snap1->operation_classifications['Exempt for Hire'])->toBeFalse()
        ->and($snap1->cargo_classifications['General Freight'])->toBeTrue()
        ->and($snap1->cargo_classifications['Household Goods'])->toBeFalse()
        ->and($snap1->us_inspections['vehicle_inspections'])->toBe(10)
        ->and($snap1->us_crashes['total'])->toBe(1)
        ->and($snap1->safety_rating_data['rating'])->toBe('Satisfactory');

    // Refresh creates a second snapshot without overwriting the first
    $this->actingAs($user)
        ->post(route('company.carriers.refresh', $carrier))
        ->assertRedirect();

    expect($carrier->snapshots()->count())->toBe(2);
    $snap2 = $carrier->fresh()->latestSnapshot;
    expect($snap2->power_units)->toBe(15)
        ->and($snap2->diff_from_previous)->toHaveKey('power_units')
        ->and($snap1->fresh()->power_units)->toBe(12);
});

it('enforces monthly search quota server-side and logs scraping errors', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $company = Company::create([
        'name' => 'Quota Co',
        'slug' => 'quota-co',
        'status' => 'active',
        'owner_id' => $user->id,
        'max_monthly_searches_override' => 1,
    ]);
    CompanyUser::create(['company_id' => $company->id, 'user_id' => $user->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $user->update(['current_company_id' => $company->id]);
    app(SubscriptionService::class)->assignDefaultTrial($company);

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::response('<html><body>Record Not Found</body></html>', 200),
    ]);

    // First failed search is logged
    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => '9999999',
        ])
        ->assertRedirect();

    $job = ScrapingJob::where('company_id', $company->id)->firstOrFail();
    expect($job->status)->toBe('failed')
        ->and($job->error_code)->toBe('NOT_FOUND');

    // Exhaust quota
    $company->currentMonthUsage()->update(['searches_count' => 1]);

    $this->actingAs($user)
        ->post(route('company.search.submit'), [
            'search_type' => 'usdot',
            'search_query' => '2519560',
        ])
        ->assertSessionHas('error');
});

it('queues a bulk range scan, creates target list, and auto-saves found carriers', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $company = Company::create(['name' => 'Bulk Co', 'slug' => 'bulk-co', 'status' => 'active', 'owner_id' => $user->id]);
    CompanyUser::create(['company_id' => $company->id, 'user_id' => $user->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $user->update(['current_company_id' => $company->id]);
    app(SubscriptionService::class)->assignDefaultTrial($company);

    Http::fake([
        'safer.fmcsa.dot.gov/*' => Http::response(sampleSaferHtml('8', 'BULK CARRIER LLC'), 200),
    ]);

    $this->actingAs($user)
        ->post(route('company.search.bulk'), [
            'search_type' => 'mc_mx',
            'bulk_mode' => 'range',
            'range_start' => 'MC-874540',
            'range_end' => 'MC-874542',
            'new_list_name' => 'MC Range Test',
            'auto_save' => '1',
        ])
        ->assertRedirect(route('company.scraping-history'))
        ->assertSessionHas('success');

    expect($company->scrapingJobs()->count())->toBe(3)
        ->and($company->carrierLists()->where('name', 'MC Range Test')->exists())->toBeTrue()
        ->and($company->companyCarriers()->where('is_saved', true)->count())->toBe(1);
});
