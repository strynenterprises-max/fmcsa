<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// For cPanel / StackCP shared hosting: a single 1-minute cron running `php artisan schedule:run`
// will automatically process queued SAFER lookups without needing Supervisor.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=2 --sleep=0')
    ->everyMinute()
    ->withoutOverlapping(2);

Schedule::command('billing:generate-monthly-invoices')
    ->monthlyOn(1, '00:15')
    ->withoutOverlapping();
