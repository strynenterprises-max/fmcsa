<?php

use App\Models\Carrier;
use App\Models\Company;
use App\Models\CompanyCarrier;
use App\Models\CompanyUser;
use App\Models\ExportJob;
use App\Models\Plan;
use App\Models\PlatformSetting;
use App\Models\User;
use App\Services\Subscription\SubscriptionService;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');
    Storage::fake('local');
});

it('exports carriers to XLSX and enforces plan bulk export limits and tenant download isolation', function () {
    $userA = User::factory()->create(['email_verified_at' => now()]);
    $companyA = Company::create(['name' => 'Export Alpha', 'slug' => 'export-alpha', 'status' => 'active', 'owner_id' => $userA->id]);
    CompanyUser::create(['company_id' => $companyA->id, 'user_id' => $userA->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $userA->update(['current_company_id' => $companyA->id]);

    $starter = Plan::where('slug', 'starter')->firstOrFail();
    $growth = Plan::where('slug', 'growth')->firstOrFail();
    app(SubscriptionService::class)->assignDefaultTrial($companyA, $starter);

    $carrier = Carrier::create([
        'usdot_number' => '1234567',
        'legal_name' => 'EXPORT TEST CARRIER INC',
        'usdot_status' => 'ACTIVE',
        'power_units' => 5,
    ]);
    CompanyCarrier::create(['company_id' => $companyA->id, 'carrier_id' => $carrier->id, 'is_saved' => true]);

    // Starter plan blocks bulk export
    $this->actingAs($userA)
        ->post(route('company.exports.store'), [
            'format' => 'xlsx',
            'scope' => 'all',
        ])
        ->assertSessionHas('error');

    // Upgrade to Growth -> bulk export allowed
    app(SubscriptionService::class)->changePlan($companyA, $growth, 'monthly', 'active');

    $this->actingAs($userA)
        ->post(route('company.exports.store'), [
            'format' => 'xlsx',
            'scope' => 'all',
        ])
        ->assertRedirect(route('company.exports.index'));

    $export = ExportJob::where('company_id', $companyA->id)->firstOrFail();
    expect($export->status)->toBe('completed')
        ->and($export->row_count)->toBe(1);
    Storage::disk('local')->assertExists($export->file_path);

    // Another company cannot download Company A's export
    $userB = User::factory()->create(['email_verified_at' => now()]);
    $companyB = Company::create(['name' => 'Export Beta', 'slug' => 'export-beta', 'status' => 'active', 'owner_id' => $userB->id]);
    CompanyUser::create(['company_id' => $companyB->id, 'user_id' => $userB->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $userB->update(['current_company_id' => $companyB->id]);
    app(SubscriptionService::class)->assignDefaultTrial($companyB, $growth);

    $this->actingAs($userB)
        ->get(route('company.exports.download', $export))
        ->assertForbidden();

    // Company A can download
    $this->actingAs($userA)
        ->get(route('company.exports.download', $export))
        ->assertOk();
});
