<?php

namespace App\Services\Safer;

use App\Models\ScrapingJob;
use App\Models\ScrapingLog;
use App\Services\Proxy\ProxyManager;
use App\Services\Subscription\QuotaService;

class SaferRequestManager
{
    public function __construct(
        protected CarrierSearch $carrierSearch,
        protected SnapshotParser $snapshotParser,
        protected CarrierDataNormalizer $normalizer,
        protected ProxyManager $proxyManager,
        protected QuotaService $quotaService,
    ) {}

    public function execute(ScrapingJob $job): ScrapingJob
    {
        $startedAt = microtime(true);
        $proxy = $this->proxyManager->selectActiveProxy();

        $job->update([
            'status' => 'processing',
            'proxy_id' => $proxy?->id,
            'attempts_count' => $job->attempts_count + 1,
            'started_at' => now(),
        ]);

        $this->log($job, 'info', 'job.started', "Started {$job->search_type} search for {$job->search_query}.", [
            'proxy_id' => $proxy?->id,
            'is_refresh' => $job->is_refresh,
        ]);

        try {
            $result = $this->carrierSearch->search($job->search_type, $job->search_query, $proxy);
            $this->log($job, 'info', 'safer.fetched', "Fetched SAFER response ({$result['status']}).", [
                'url' => $result['url'],
            ]);

            $parsed = $this->snapshotParser->parse($result['html'], $result['url']);

            if (empty($parsed['usdot_number']) && empty($parsed['legal_name'])) {
                throw new \RuntimeException('Unable to parse carrier identity from SAFER response.', 500);
            }

            $persisted = $this->normalizer->persist($parsed);
            $carrier = $persisted['carrier'];
            $snapshot = $persisted['snapshot'];

            if ($proxy) {
                $proxy->increment('success_count');
                $proxy->update(['last_status' => 'healthy', 'last_error' => null]);
            }

            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            $job->update([
                'carrier_id' => $carrier->id,
                'snapshot_id' => $snapshot->id,
                'status' => 'completed',
                'completed_at' => now(),
                'duration_ms' => $durationMs,
                'error_code' => null,
                'error_message' => null,
            ]);

            $this->quotaService->recordSearchAttempt($job->company, true, $job->is_refresh);

            $this->log($job, 'info', 'job.completed', "Collected snapshot #{$snapshot->id} for USDOT {$carrier->usdot_number}.", [
                'carrier_id' => $carrier->id,
                'snapshot_id' => $snapshot->id,
                'duration_ms' => $durationMs,
            ]);

            return $job->fresh(['carrier', 'snapshot']);
        } catch (\Throwable $e) {
            if ($proxy) {
                $proxy->increment('failure_count');
                $proxy->update(['last_error' => $e->getMessage()]);
            }

            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);
            $errorCode = $this->classifyError($e);

            $job->update([
                'status' => 'failed',
                'completed_at' => now(),
                'duration_ms' => $durationMs,
                'error_code' => $errorCode,
                'error_message' => $e->getMessage(),
            ]);

            $this->quotaService->recordSearchAttempt($job->company, false, $job->is_refresh);

            $this->log($job, 'error', 'job.failed', $e->getMessage(), [
                'error_code' => $errorCode,
                'duration_ms' => $durationMs,
            ]);

            return $job;
        }
    }

    protected function classifyError(\Throwable $e): string
    {
        return match ((int) $e->getCode()) {
            422 => 'INVALID_INPUT',
            404 => 'NOT_FOUND',
            409 => 'MULTIPLE_MATCHES',
            502 => 'HTTP_ERROR',
            500 => 'PARSE_ERROR',
            default => str_contains(strtolower($e->getMessage()), 'timed out') ? 'TIMEOUT' : 'SCRAPE_ERROR',
        };
    }

    protected function log(ScrapingJob $job, string $level, string $event, string $message, array $context = []): void
    {
        ScrapingLog::create([
            'scraping_job_id' => $job->id,
            'company_id' => $job->company_id,
            'level' => $level,
            'event' => $event,
            'message' => $message,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
