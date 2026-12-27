<?php

use App\Models\BillingSetting;
use App\Models\User;
use Database\Seeders\PlatformSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PlatformSettingSeeder::class);
    BillingSetting::create([
        'standard_collection_rate' => '0.05000',
        'currency' => 'USD',
        'invoice_due_days' => 7,
        'tax_rate_percent' => '0.00',
        'is_active' => true,
    ]);
    BillingSetting::clearCache();
});

it('renders all Super Admin modules across Overview, Customers, Carrier Operations, Finance, and System', function () {
    $admin = User::factory()->create(['is_super_admin' => true, 'email_verified_at' => now()]);
    $regular = User::factory()->create(['is_super_admin' => false, 'email_verified_at' => now()]);

    $routes = [
        'admin.dashboard',
        'admin.analytics',
        'admin.companies.index',
        'admin.users.index',
        'admin.roles',
        'admin.carriers.index',
        'admin.scraping-jobs',
        'admin.scraping-logs',
        'admin.data-refresh',
        'admin.proxies.index',
        'admin.billing.index',
        'admin.billing.usage.index',
        'admin.billing.invoices.index',
        'admin.billing.payments.index',
        'admin.billing.settings.index',
        'admin.monitoring',
        'admin.notifications',
        'admin.support-tickets.index',
        'admin.audit-logs',
        'admin.settings',
    ];

    foreach ($routes as $name) {
        $this->actingAs($admin)->get(route($name))->assertOk();
        $this->actingAs($regular)->get(route($name))->assertForbidden();
    }
});
