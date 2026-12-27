<?php

namespace App\Services\Safer;

use App\Models\CarrierListItem;
use App\Models\CompanyCarrier;
use App\Models\PlatformSetting;
use App\Models\ProxySetting;
use App\Models\ScrapingJob;
use App\Models\ScrapingLog;
use App\Services\Billing\BillingService;
use App\Services\Proxy\ProxyManager;
use App\Services\Subscription\QuotaService;
use Composer\CaBundle\CaBundle;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class SaferRequestManager
{
    public function __construct(
        protected CarrierSearch $carrierSearch,
        protected SnapshotParser $snapshotParser,
        protected CarrierDataNormalizer $normalizer,
        protected ProxyManager $proxyManager,
        protected QuotaService $quotaService,
        protected BillingService $billingService,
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
            $this->billingService->recordBillableCollection($job, $carrier);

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

    /**
     * Execute a chunk of ScrapingJobs concurrently using Http::pool() for high-throughput batch scanning.
     *
     * @param  Collection<int, ScrapingJob>  $jobs
     */
    public function executeBatch(Collection $jobs, ?int $carrierListId = null, bool $autoSave = false): void
    {
        $activeJobs = $jobs->filter(fn (ScrapingJob $j) => $j->status !== 'cancelled')->values();
        if ($activeJobs->isEmpty()) {
            return;
        }

        $proxy = $this->proxyManager->selectActiveProxy();
        $timeout = (int) PlatformSetting::getValue('safer_request_timeout', 20);
        $caBundle = CaBundle::getBundledCaBundlePath();
        $batchStartedAt = microtime(true);

        foreach ($activeJobs as $job) {
            $job->update([
                'status' => 'processing',
                'proxy_id' => $proxy?->id,
                'attempts_count' => $job->attempts_count + 1,
                'started_at' => now(),
            ]);
        }

        $responses = Http::pool(function (Pool $pool) use ($activeJobs, $proxy, $timeout, $caBundle) {
            $requests = [];
            foreach ($activeJobs as $job) {
                $normalized = $this->carrierSearch->normalizeQuery($job->search_type, $job->search_query);
                $param = $job->search_type === 'mc_mx' ? 'MC_MX' : 'USDOT';
                $options = ['verify' => $caBundle];
                if ($proxy) {
                    $options['proxy'] = $proxy->toProxyUrl();
                }

                $requests[$job->id] = $pool->as((string) $job->id)
                    ->timeout($timeout)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.9',
                    ])
                    ->withOptions($options)
                    ->asForm()
                    ->post(SaferClient::QUERY_URL, [
                        'searchtype' => 'ANY',
                        'query_type' => 'queryCarrierSnapshot',
                        'query_param' => $param,
                        'query_string' => $normalized,
                    ]);
            }

            return $requests;
        });

        foreach ($activeJobs as $job) {
            $startedAt = microtime(true);
            try {
                $response = $responses[(string) $job->id] ?? null;

                if ($response instanceof \Throwable) {
                    throw $response;
                }

                if (! $response instanceof Response || ! $response->successful()) {
                    $status = $response instanceof Response ? $response->status() : 502;
                    throw new \RuntimeException("SAFER returned HTTP status {$status}.", 502);
                }

                $normalized = $this->carrierSearch->normalizeQuery($job->search_type, $job->search_query);
                $url = app(SaferClient::class)->buildSnapshotUrl($job->search_type, $normalized);
                $resolved = $this->carrierSearch->resolveHtmlResponse(
                    $response->body(),
                    $url,
                    $response->status(),
                    $job->search_type,
                    $normalized,
                    $proxy
                );

                $parsed = $this->snapshotParser->parse($resolved['html'], $resolved['url']);
                if (empty($parsed['usdot_number']) && empty($parsed['legal_name'])) {
                    throw new \RuntimeException('Unable to parse carrier identity from SAFER response.', 500);
                }

                $persisted = $this->normalizer->persist($parsed);
                $carrier = $persisted['carrier'];
                $snapshot = $persisted['snapshot'];

                if ($autoSave || $carrierListId) {
                    CompanyCarrier::updateOrCreate(
                        ['company_id' => $job->company_id, 'carrier_id' => $carrier->id],
                        ['saved_by' => $job->user_id, 'is_saved' => true, 'last_viewed_at' => now()]
                    );
                }

                if ($carrierListId) {
                    CarrierListItem::firstOrCreate(
                        ['carrier_list_id' => $carrierListId, 'company_id' => $job->company_id, 'carrier_id' => $carrier->id],
                        ['added_by' => $job->user_id]
                    );
                }

                if ($proxy) {
                    $proxy->increment('success_count');
                }

                $durationMs = (int) round((microtime(true) - $batchStartedAt) * 1000);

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
            $this->billingService->recordBillableCollection($job, $carrier);
                $this->log($job, 'info', 'job.completed', "Collected snapshot #{$snapshot->id} for USDOT {$carrier->usdot_number}.", [
                    'carrier_id' => $carrier->id,
                    'snapshot_id' => $snapshot->id,
                    'duration_ms' => $durationMs,
                ]);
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
            }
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
