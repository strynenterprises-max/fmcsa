<?php

use App\Models\BillingSetting;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\PlatformSetting;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');
    BillingSetting::create([
        'standard_collection_rate' => '0.05000',
        'currency' => 'USD',
        'invoice_due_days' => 7,
        'tax_rate_percent' => '0.00',
        'is_active' => true,
    ]);
    BillingSetting::clearCache();
});

it('renders all Company Workspace modules across Workspace and Account', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $company = Company::create(['name' => 'Workspace Co', 'slug' => 'workspace-co', 'status' => 'active', 'owner_id' => $user->id]);
    CompanyUser::create([
        'company_id' => $company->id,
        'user_id' => $user->id,
        'role' => 'company_admin',
        'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS,
        'is_active' => true,
    ]);
    $user->update(['current_company_id' => $company->id]);
    $company->getOrCreateBillingSetting();

    $routes = [
        'company.dashboard',
        'company.search',
        'company.bulk-search',
        'company.carriers.index',
        'company.lists.index',
        'company.exports.index',
        'company.scraping-history',
        'company.billing.index',
        'company.billing.invoices.index',
        'company.billing.usage.index',
        'company.team.index',
        'company.notifications',
        'company.activity-logs',
        'company.support-tickets.index',
        'company.settings',
    ];

    foreach ($routes as $name) {
        $this->actingAs($user)->get(route($name))->assertOk();
    }

    // Ticket creation & tenant isolation
    $this->actingAs($user)->post(route('company.support-tickets.store'), [
        'subject' => 'Need billing clarification',
        'category' => 'billing',
        'priority' => 'normal',
        'message' => 'Please verify our invoice.',
    ])->assertRedirect();

    $ticket = SupportTicket::where('company_id', $company->id)->firstOrFail();

    $otherUser = User::factory()->create(['email_verified_at' => now()]);
    $otherCo = Company::create(['name' => 'Other Co', 'slug' => 'other-co', 'status' => 'active', 'owner_id' => $otherUser->id]);
    CompanyUser::create(['company_id' => $otherCo->id, 'user_id' => $otherUser->id, 'role' => 'company_admin', 'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS, 'is_active' => true]);
    $otherUser->update(['current_company_id' => $otherCo->id]);

    $this->actingAs($otherUser)->get(route('company.support-tickets.show', $ticket))->assertForbidden();
});
