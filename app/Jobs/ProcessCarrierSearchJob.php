<?php

namespace App\Jobs;

use App\Models\ScrapingJob;
use App\Services\Safer\SaferRequestManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessCarrierSearchJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 60;

    public function __construct(
        public ScrapingJob $scrapingJob
    ) {}

    public function handle(SaferRequestManager $manager): void
    {
        if ($this->scrapingJob->status === 'cancelled') {
            return;
        }

        $manager->execute($this->scrapingJob);
    }
}
