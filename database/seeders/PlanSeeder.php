<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'Essential carrier intelligence for small dispatchers and freight brokers.',
                'monthly_price' => 29.00,
                'annual_price' => 290.00,
                'monthly_search_limit' => 100,
                'max_users' => 3,
                'max_saved_carriers' => 250,
                'max_concurrent_jobs' => 2,
                'history_days' => 30,
                'bulk_export_allowed' => false,
                'trial_days' => 14,
                'is_active' => true,
                'sort_order' => 1,
                'features' => [
                    '100 monthly SAFER carrier searches',
                    'Up to 3 team members',
                    '250 saved carrier profiles',
                    'Single-carrier XLSX & CSV export',
                    '30-day snapshot history',
                ],
            ],
            [
                'name' => 'Growth',
                'slug' => 'growth',
                'description' => 'Designed for growing brokerages, compliance teams, and logistics firms.',
                'monthly_price' => 79.00,
                'annual_price' => 790.00,
                'monthly_search_limit' => 500,
                'max_users' => 10,
                'max_saved_carriers' => 2500,
                'max_concurrent_jobs' => 5,
                'history_days' => 180,
                'bulk_export_allowed' => true,
                'trial_days' => 14,
                'is_active' => true,
                'sort_order' => 2,
                'features' => [
                    '500 monthly SAFER carrier searches',
                    'Up to 10 team members',
                    '2,500 saved carrier profiles',
                    'Bulk & filtered XLSX/CSV exports',
                    'Custom carrier lists & internal notes',
                    '180-day snapshot history',
                ],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'High-volume carrier intelligence with priority concurrency and extended retention.',
                'monthly_price' => 199.00,
                'annual_price' => 1990.00,
                'monthly_search_limit' => 2500,
                'max_users' => 50,
                'max_saved_carriers' => 25000,
                'max_concurrent_jobs' => 10,
                'history_days' => 365,
                'bulk_export_allowed' => true,
                'trial_days' => 14,
                'is_active' => true,
                'sort_order' => 3,
                'features' => [
                    '2,500 monthly SAFER carrier searches',
                    'Up to 50 team members',
                    '25,000 saved carrier profiles',
                    'Full bulk XLSX/CSV export suite',
                    '365-day snapshot history & audit trail',
                    'Priority scraping concurrency',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
