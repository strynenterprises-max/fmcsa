<?php

namespace App\Jobs;

use App\Models\ScrapingJob;
use App\Services\Safer\SaferRequestManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessBulkCarrierBatchJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 120;

    /**
     * @param  array<int, int>  $scrapingJobIds
     */
    public function __construct(
        public array $scrapingJobIds,
        public ?int $carrierListId = null,
        public bool $autoSave = false,
    ) {}

    public function handle(SaferRequestManager $manager): void
    {
        $jobs = ScrapingJob::with('company')
            ->whereIn('id', $this->scrapingJobIds)
            ->orderBy('id')
            ->get();

        $manager->executeBatch($jobs, $this->carrierListId, $this->autoSave);
    }
}
