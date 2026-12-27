<?php

namespace App\Services\Safer;

use App\Models\ProxySetting;
use RuntimeException;
use Symfony\Component\DomCrawler\Crawler;

class CarrierSearch
{
    public function __construct(
        protected SaferClient $client
    ) {}

    public function normalizeQuery(string $searchType, string $rawQuery): string
    {
        $cleaned = strtoupper(trim($rawQuery));

        if ($searchType === 'usdot') {
            $digits = preg_replace('/\D+/', '', $cleaned) ?? '';
            if ($digits === '' || strlen($digits) > 10) {
                throw new RuntimeException('Invalid USDOT number format. Enter 1 to 10 digits.', 422);
            }

            return ltrim($digits, '0') ?: '0';
        }

        // MC/MX/FF format: strip prefix like MC-, MC, MX-, FF-
        $digits = preg_replace('/^(MC|MX|FF)[-\s]*/i', '', $cleaned) ?? '';
        $digits = preg_replace('/\D+/', '', $digits) ?? '';
        if ($digits === '' || strlen($digits) > 10) {
            throw new RuntimeException('Invalid MC/MX number format. Example: MC-874542 or 874542.', 422);
        }

        return $digits;
    }

    /**
     * @return array{html: string, url: string, status: int}
     */
    public function search(string $searchType, string $rawQuery, ?ProxySetting $proxy = null): array
    {
        $normalized = $this->normalizeQuery($searchType, $rawQuery);
        $url = $this->client->buildSnapshotUrl($searchType, $normalized);

        $response = $this->client->fetchByQuery($searchType, $normalized, $proxy);

        if (! $response->successful()) {
            throw new RuntimeException("SAFER returned HTTP status {$response->status()}.", 502);
        }

        return $this->resolveHtmlResponse($response->body(), $url, $response->status(), $searchType, $normalized, $proxy);
    }

    /**
     * @return array{html: string, url: string, status: int}
     */
    public function resolveHtmlResponse(
        string $html,
        string $url,
        int $status,
        string $searchType,
        string $normalized,
        ?ProxySetting $proxy = null
    ): array {
        if ($this->isNotFoundPage($html)) {
            throw new RuntimeException("No carrier record found in SAFER for {$searchType} {$normalized}.", 404);
        }

        // If SAFER returned an intermediate selection list, resolve the first matching snapshot link if unambiguous
        if ($this->isMultipleMatchPage($html)) {
            $resolvedUrl = $this->extractFirstSnapshotLink($html);
            if (! $resolvedUrl) {
                throw new RuntimeException("Multiple carrier matches found for {$normalized}; unable to resolve a single snapshot.", 409);
            }

            $followUp = $this->client->fetchSnapshotUrl($resolvedUrl, $proxy);
            if (! $followUp->successful()) {
                throw new RuntimeException("SAFER follow-up returned HTTP status {$followUp->status()}.", 502);
            }

            $html = $followUp->body();
            $url = $resolvedUrl;

            if ($this->isNotFoundPage($html)) {
                throw new RuntimeException("Resolved carrier record is inactive or unavailable in SAFER.", 404);
            }
        }

        return [
            'html' => $html,
            'url' => $url,
            'status' => $status,
        ];
    }

    protected function isNotFoundPage(string $html): bool
    {
        $lower = strtolower($html);

        return str_contains($lower, 'record not found')
            || str_contains($lower, 'record inactive')
            || str_contains($lower, 'no records matching')
            || str_contains($lower, 'does not exist');
    }

    protected function isMultipleMatchPage(string $html): bool
    {
        return ! str_contains($html, 'Entity Type:') && str_contains($html, 'queryCarrierSnapshot');
    }

    protected function extractFirstSnapshotLink(string $html): ?string
    {
        $crawler = new Crawler($html);
        $links = $crawler->filter('a[href*="queryCarrierSnapshot"]');

        if ($links->count() === 1) {
            $href = $links->first()->attr('href');
            if ($href) {
                return str_starts_with($href, 'http')
                    ? $href
                    : 'https://safer.fmcsa.dot.gov/'.ltrim($href, '/');
            }
        }

        return null;
    }
}
