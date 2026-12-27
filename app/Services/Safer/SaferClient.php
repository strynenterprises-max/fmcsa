<?php

namespace App\Services\Safer;

use App\Models\PlatformSetting;
use App\Models\ProxySetting;
use Composer\CaBundle\CaBundle;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class SaferClient
{
    public const QUERY_URL = 'https://safer.fmcsa.dot.gov/query.asp';

    public function fetchByQuery(string $searchType, string $queryString, ?ProxySetting $proxy = null): Response
    {
        $param = $searchType === 'mc_mx' ? 'MC_MX' : 'USDOT';
        $timeout = (int) PlatformSetting::getValue('safer_request_timeout', 20);

        $request = Http::timeout($timeout)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ]);

        $options = ['verify' => CaBundle::getBundledCaBundlePath()];
        if ($proxy) {
            $options['proxy'] = $proxy->toProxyUrl();
        }
        $request = $request->withOptions($options);

        return $request->asForm()->post(self::QUERY_URL, [
            'searchtype' => 'ANY',
            'query_type' => 'queryCarrierSnapshot',
            'query_param' => $param,
            'query_string' => $queryString,
        ]);
    }

    public function fetchSnapshotUrl(string $url, ?ProxySetting $proxy = null): Response
    {
        $timeout = (int) PlatformSetting::getValue('safer_request_timeout', 20);

        $request = Http::timeout($timeout)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ]);

        $options = ['verify' => CaBundle::getBundledCaBundlePath()];
        if ($proxy) {
            $options['proxy'] = $proxy->toProxyUrl();
        }
        $request = $request->withOptions($options);

        return $request->get($url);
    }

    public function buildSnapshotUrl(string $searchType, string $queryString): string
    {
        $param = $searchType === 'mc_mx' ? 'MC_MX' : 'USDOT';

        return self::QUERY_URL.'?'.http_build_query([
            'searchtype' => 'ANY',
            'query_type' => 'queryCarrierSnapshot',
            'query_param' => $param,
            'query_string' => $queryString,
        ]);
    }
}
