<?php

use App\Models\Company;
use App\Models\PlatformSetting;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlanSeeder::class);
    $this->seed(PlatformSettingSeeder::class);
    PlatformSetting::setValue('require_email_verification', false, 'boolean', 'registration');
});

it('renders public marketing and legal pages', function () {
    foreach (['/', '/features', '/pricing', '/about', '/contact', '/terms', '/privacy'] as $uri) {
        $this->get($uri)->assertOk();
    }
});

it('allows self-service company registration and assigns default trial subscription', function () {
    $response = $this->post('/register', [
        'company_name' => 'Apex Freight Brokers',
        'name' => 'Jane Doe',
        'email' => 'jane@apexfreight.test',
        'phone' => '+1-555-0199',
        'country' => 'United States',
        'website' => 'https://apexfreight.test',
        'company_size' => '11-50',
        'plan_slug' => 'starter',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
        'terms' => '1',
    ]);

    $response->assertRedirect(route('company.dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'jane@apexfreight.test')->firstOrFail();
    $company = Company::where('owner_id', $user->id)->firstOrFail();

    expect($company->slug)->toBe('apex-freight-brokers')
        ->and($company->status)->toBe('active')
        ->and($user->isCompanyAdmin($company))->toBeTrue()
        ->and($company->activeSubscription())->not->toBeNull()
        ->and($company->activeSubscription()->status)->toBe('trialing');
});

it('blocks registration when registration mode is invite_only', function () {
    PlatformSetting::setValue('registration_mode', 'invite_only', 'string', 'registration');

    $this->post('/register', [
        'company_name' => 'Blocked Co',
        'name' => 'Test User',
        'email' => 'blocked@example.test',
        'phone' => '123456',
        'country' => 'US',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
        'terms' => '1',
    ])->assertForbidden();
});

it('blocks suspended company from accessing workspace', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $company = Company::create([
        'name' => 'Suspended Logistics',
        'slug' => 'suspended-logistics',
        'status' => 'suspended',
        'suspension_reason' => 'Non-payment',
        'owner_id' => $user->id,
    ]);
    $company->users()->attach($user->id, ['role' => 'company_admin', 'is_active' => true]);
    $user->update(['current_company_id' => $company->id]);

    $this->actingAs($user)
        ->get(route('company.dashboard'))
        ->assertStatus(403)
        ->assertSee('Company Workspace Suspended');
});
