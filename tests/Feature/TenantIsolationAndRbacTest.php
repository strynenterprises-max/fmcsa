<?php

use App\Models\CarrierList;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\PlatformSetting;
use App\Models\ProxySetting;
use App\Models\User;
use App\Services\Subscription\SubscriptionService;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');
});

function createTenant(string $name, string $email): array
{
    $user = User::factory()->create(['email' => $email, 'email_verified_at' => now()]);
    $company = Company::create([
        'name' => $name,
        'slug' => str($name)->slug()->toString(),
        'status' => 'active',
        'owner_id' => $user->id,
    ]);
    CompanyUser::create([
        'company_id' => $company->id,
        'user_id' => $user->id,
        'role' => 'company_admin',
        'permissions' => CompanyUser::DEFAULT_EMPLOYEE_PERMISSIONS,
        'is_active' => true,
    ]);
    $user->update(['current_company_id' => $company->id]);
    app(SubscriptionService::class)->assignDefaultTrial($company);

    return [$user, $company];
}

it('enforces strict tenant isolation on carrier lists', function () {
    [$userA, $companyA] = createTenant('Company Alpha', 'alpha@test.com');
    [$userB, $companyB] = createTenant('Company Beta', 'beta@test.com');

    $listB = CarrierList::create([
        'company_id' => $companyB->id,
        'created_by' => $userB->id,
        'name' => 'Beta Private List',
    ]);

    $this->actingAs($userA)
        ->get(route('company.lists.show', $listB))
        ->assertForbidden();

    $this->actingAs($userA)
        ->delete(route('company.lists.destroy', $listB))
        ->assertForbidden();
});

it('prevents non-admin employees from accessing company admin routes', function () {
    [$admin, $company] = createTenant('Admin Co', 'admin@co.test');
    $employee = User::factory()->create(['email_verified_at' => now(), 'current_company_id' => $company->id]);
    CompanyUser::create([
        'company_id' => $company->id,
        'user_id' => $employee->id,
        'role' => 'employee',
        'permissions' => ['search', 'view'],
        'is_active' => true,
    ]);

    $this->actingAs($employee)->get(route('company.team.index'))->assertForbidden();
    $this->actingAs($employee)->get(route('company.subscription.index'))->assertForbidden();
    $this->actingAs($employee)->get(route('company.settings'))->assertForbidden();
    $this->actingAs($employee)->get(route('admin.dashboard'))->assertForbidden();
});

it('allows super admin to manage companies and store encrypted proxy credentials', function () {
    $superAdmin = User::factory()->create(['is_super_admin' => true, 'email_verified_at' => now()]);
    [$userA, $companyA] = createTenant('Target Co', 'target@co.test');

    $this->actingAs($superAdmin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Target Co');

    $this->actingAs($superAdmin)
        ->post(route('admin.companies.suspend', $companyA), ['suspension_reason' => 'Audit review'])
        ->assertRedirect();

    expect($companyA->fresh()->status)->toBe('suspended');

    $this->actingAs($superAdmin)
        ->post(route('admin.proxies.store'), [
            'name' => 'Primary US Proxy',
            'host' => '10.0.0.5',
            'port' => 8080,
            'protocol' => 'http',
            'username' => 'proxyuser',
            'password' => 'supersecretpass',
        ])
        ->assertRedirect();

    $proxy = ProxySetting::firstOrFail();
    expect($proxy->encrypted_password)->not->toBe('supersecretpass')
        ->and($proxy->getDecryptedPassword())->toBe('supersecretpass');

    $this->actingAs($superAdmin)
        ->get(route('admin.proxies.index'))
        ->assertOk()
        ->assertDontSee('supersecretpass');
});
