<?php

namespace App\Jobs;

use App\Models\CarrierListItem;
use App\Models\CompanyCarrier;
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
        public ScrapingJob $scrapingJob,
        public ?int $carrierListId = null,
        public bool $autoSave = false,
    ) {}

    public function handle(SaferRequestManager $manager): void
    {
        if ($this->scrapingJob->status === 'cancelled') {
            return;
        }

        $completed = $manager->execute($this->scrapingJob);

        if ($completed->status === 'completed' && $completed->carrier) {
            if ($this->autoSave || $this->carrierListId) {
                CompanyCarrier::updateOrCreate(
                    [
                        'company_id' => $completed->company_id,
                        'carrier_id' => $completed->carrier->id,
                    ],
                    [
                        'saved_by' => $completed->user_id,
                        'is_saved' => true,
                        'last_viewed_at' => now(),
                    ]
                );
            }

            if ($this->carrierListId) {
                CarrierListItem::firstOrCreate(
                    [
                        'carrier_list_id' => $this->carrierListId,
                        'company_id' => $completed->company_id,
                        'carrier_id' => $completed->carrier->id,
                    ],
                    [
                        'added_by' => $completed->user_id,
                    ]
                );
            }
        }
    }
}
