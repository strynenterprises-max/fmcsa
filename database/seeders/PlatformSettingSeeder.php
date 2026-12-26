<?php

namespace Database\Seeders;

use App\Models\PlatformSetting;
use Illuminate\Database\Seeder;

class PlatformSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'registration_mode', 'value' => 'open', 'type' => 'string', 'group' => 'registration'],
            ['key' => 'require_email_verification', 'value' => '1', 'type' => 'boolean', 'group' => 'registration'],
            ['key' => 'default_trial_plan_slug', 'value' => 'starter', 'type' => 'string', 'group' => 'registration'],
            ['key' => 'safer_request_timeout', 'value' => '20', 'type' => 'integer', 'group' => 'scraping'],
            ['key' => 'max_concurrent_scraping_tasks', 'value' => '10', 'type' => 'integer', 'group' => 'scraping'],
            ['key' => 'charge_credit_on_refresh', 'value' => '1', 'type' => 'boolean', 'group' => 'scraping'],
            ['key' => 'charge_credit_on_failed', 'value' => '0', 'type' => 'boolean', 'group' => 'scraping'],
            ['key' => 'data_retention_days', 'value' => '365', 'type' => 'integer', 'group' => 'retention'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'general'],
            ['key' => 'system_notification', 'value' => '', 'type' => 'string', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            PlatformSetting::setValue($setting['key'], $setting['value'], $setting['type'], $setting['group']);
        }
    }
}
