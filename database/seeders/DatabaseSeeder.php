<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PlanSeeder::class,
            PlatformSettingSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@saferintel.test'],
            [
                'name' => 'Platform Super Admin',
                'phone' => '+1-800-555-0100',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'is_super_admin' => true,
                'is_active' => true,
            ]
        );
    }
}
