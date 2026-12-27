<?php

namespace App\Services\Proxy;

use App\Models\ProxySetting;
use Composer\CaBundle\CaBundle;
use Illuminate\Support\Facades\Http;

class ProxyManager
{
    public function selectActiveProxy(): ?ProxySetting
    {
        return ProxySetting::where('is_active', true)
            ->orderByRaw("CASE WHEN last_status = 'healthy' THEN 0 WHEN last_status = 'unknown' THEN 1 ELSE 2 END")
            ->orderBy('failure_count')
            ->first();
    }

    public function testConnection(ProxySetting $proxy, int $timeout = 10): array
    {
        try {
            $response = Http::timeout($timeout)
                ->withOptions([
                    'proxy' => $proxy->toProxyUrl(),
                    'verify' => CaBundle::getBundledCaBundlePath(),
                ])
                ->get('https://safer.fmcsa.dot.gov/CompanySnapshot.aspx');

            $ok = $response->successful();
            $proxy->update([
                'last_tested_at' => now(),
                'last_status' => $ok ? 'healthy' : 'failed',
                'last_error' => $ok ? null : "HTTP {$response->status()}",
            ]);

            return [
                'success' => $ok,
                'status' => $response->status(),
                'error' => $ok ? null : "HTTP {$response->status()}",
            ];
        } catch (\Throwable $e) {
            $proxy->update([
                'last_tested_at' => now(),
                'last_status' => 'failed',
                'last_error' => $e->getMessage(),
                'failure_count' => $proxy->failure_count + 1,
            ]);

            return [
                'success' => false,
                'status' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}
