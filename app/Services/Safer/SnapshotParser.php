<?php

namespace App\Services\Safer;

use Carbon\Carbon;
use Symfony\Component\DomCrawler\Crawler;

class SnapshotParser
{
    public const PARSER_VERSION = '1.0.0';

    public const OPERATION_CLASSIFICATIONS = [
        'Auth. For Hire' => 'Authorized for Hire',
        'Exempt For Hire' => 'Exempt for Hire',
        'Private(Property)' => 'Private Property',
        'Priv. Pass. (Business)' => 'Private Passenger Business',
        'Priv. Pass.(Non-business)' => 'Private Passenger Non-Business',
        'Migrant' => 'Migrant',
        'U.S. Mail' => 'US Mail',
        'Fed. Gov\'t' => 'Federal Government',
        'State Gov\'t' => 'State Government',
        'Local Gov\'t' => 'Local Government',
        'Indian Nation' => 'Indian Nation',
    ];

    public const CARRIER_OPERATIONS = [
        'Interstate' => 'Interstate',
        'Intrastate Only (HM)' => 'Intrastate Only HM',
        'Intrastate Only (Non-HM)' => 'Intrastate Only Non-HM',
    ];

    public const CARGO_CLASSIFICATIONS = [
        'General Freight' => 'General Freight',
        'Household Goods' => 'Household Goods',
        'Metal: sheets, coils, rolls' => 'Metal',
        'Motor Vehicles' => 'Motor Vehicles',
        'Drive/Tow away' => 'Drive/Tow Away',
        'Logs, Poles, Beams, Lumber' => 'Logs, Poles, Beams and Lumber',
        'Building Materials' => 'Building Materials',
        'Mobile Homes' => 'Mobile Homes',
        'Machinery, Large Objects' => 'Machinery and Large Objects',
        'Fresh Produce' => 'Fresh Produce',
        'Liquids/Gases' => 'Liquids and Gases',
        'Intermodal Cont.' => 'Intermodal Containers',
        'Passengers' => 'Passengers',
        'Oilfield Equipment' => 'Oilfield Equipment',
        'Livestock' => 'Livestock',
        'Grain, Feed, Hay' => 'Grain, Feed and Hay',
        'Coal/Coke' => 'Coal and Coke',
        'Meat' => 'Meat',
        'Garbage/Refuse' => 'Garbage and Refuse',
        'US Mail' => 'US Mail',
        'Chemicals' => 'Chemicals',
        'Commodities Dry Bulk' => 'Commodities Dry Bulk',
        'Refrigerated Food' => 'Refrigerated Food',
        'Beverages' => 'Beverages',
        'Paper Products' => 'Paper Products',
        'Utilities' => 'Utilities',
        'Agricultural/Farm Supplies' => 'Agricultural and Farm Supplies',
        'Construction' => 'Construction',
        'Water Well' => 'Water Well',
    ];

    public function __construct(
        protected InspectionParser $inspectionParser,
        protected CrashParser $crashParser,
        protected SafetyRatingParser $safetyRatingParser,
    ) {}

    public function parse(string $html, string $sourceUrl): array
    {
        $crawler = new Crawler($html);
        $kv = $this->extractKeyValuePairs($crawler);

        $mcMxFfRaw = $this->findValue($kv, ['MC/MX/FF Number(s):', 'MC/MX/FF Number(s)']);
        [$mcNumber, $mxNumber, $ffNumber] = $this->parseAuthorityNumbers($mcMxFfRaw);

        $mileageRaw = $this->findValue($kv, ['MCS-150 Mileage (Year):', 'MCS-150 Mileage (Year)']);
        [$mcsMileage, $mcsMileageYear] = $this->parseMileageAndYear($mileageRaw);

        $safetyRatingData = $this->safetyRatingParser->parse($crawler);

        return [
            'source_website' => 'SAFER',
            'source_url' => $sourceUrl,
            'retrieved_at' => now(),
            'data_as_of_date' => $this->extractDataAsOfDate($crawler),
            'collection_status' => 'success',
            'parser_version' => self::PARSER_VERSION,
            'response_hash' => hash('sha256', $html),
            'raw_html' => $html,

            // A. Company Information
            'legal_name' => $this->cleanText($this->findValue($kv, ['Legal Name:', 'Legal Name'])),
            'dba_name' => $this->cleanText($this->findValue($kv, ['DBA Name:', 'DBA Name'])),
            'usdot_number' => $this->cleanDigits($this->findValue($kv, ['USDOT Number:', 'USDOT Number'])),
            'entity_type' => $this->cleanText($this->findValue($kv, ['Entity Type:', 'Entity Type'])),
            'usdot_status' => $this->cleanText($this->findValue($kv, ['USDOT Status:', 'USDOT Status'])),
            'out_of_service_date' => $this->parseDate($this->findValue($kv, ['Out of Service Date:', 'Out of Service Date'])),
            'state_carrier_id' => $this->cleanText($this->findValue($kv, ['State Carrier ID Number:', 'State Carrier ID Number'])),
            'mcs_150_form_date' => $this->parseDate($this->findValue($kv, ['MCS-150 Form Date:', 'MCS-150 Form Date'])),
            'mcs_150_mileage' => $mcsMileage,
            'mcs_150_mileage_year' => $mcsMileageYear,
            'physical_address' => $this->cleanAddress($this->findValue($kv, ['Physical Address:', 'Physical Address'])),
            'mailing_address' => $this->cleanAddress($this->findValue($kv, ['Mailing Address:', 'Mailing Address'])),
            'phone' => $this->cleanText($this->findValue($kv, ['Phone:', 'Phone'])),
            'duns_number' => $this->cleanText($this->findValue($kv, ['DUNS Number:', 'DUNS Number'])),
            'power_units' => $this->parseNullableInt($this->findValue($kv, ['Power Units:', 'Power Units'])),
            'non_cmv_units' => $this->parseNullableInt($this->findValue($kv, ['Non-CMV Units:', 'Non-CMV Units'])),
            'drivers' => $this->parseNullableInt($this->findValue($kv, ['Drivers:', 'Drivers'])),

            // B. Operating Authority
            'operating_authority_status' => $this->cleanAuthorityStatus($this->findValue($kv, ['Operating Authority Status:', 'Operating Authority Status'])),
            'mc_number' => $mcNumber,
            'mx_number' => $mxNumber,
            'ff_number' => $ffNumber,
            'authority_classification' => null,
            'authority_status' => $this->cleanAuthorityStatus($this->findValue($kv, ['Operating Authority Status:', 'Operating Authority Status'])),

            // C, D, E. Classifications (preserving both selected and unselected)
            'operation_classifications' => $this->parseCheckmarks($crawler, 'Operation Classification', self::OPERATION_CLASSIFICATIONS),
            'carrier_operations' => $this->parseCheckmarks($crawler, 'Carrier Operation', self::CARRIER_OPERATIONS),
            'cargo_classifications' => $this->parseCheckmarks($crawler, 'Cargo Carried', self::CARGO_CLASSIFICATIONS),

            // F, G, H, I, J. Inspections, Crashes, Safety Rating
            'us_inspections' => $this->inspectionParser->parseUs($crawler),
            'us_crashes' => $this->crashParser->parseUs($crawler),
            'canadian_inspections' => $this->inspectionParser->parseCanadian($crawler),
            'canadian_crashes' => $this->crashParser->parseCanadian($crawler),
            'safety_rating_data' => $safetyRatingData,
        ];
    }

    protected function extractKeyValuePairs(Crawler $crawler): array
    {
        $pairs = [];

        $crawler->filter('th')->each(function (Crawler $th) use (&$pairs) {
            $node = $th->getNode(0);
            if (! $node) {
                return;
            }

            $key = $this->normalizeSpaces($th->text('', true));
            if ($key === '') {
                return;
            }

            // Walk immediate siblings to find the matching <td> in the same row
            $sibling = $node->nextSibling;
            while ($sibling) {
                if ($sibling instanceof \DOMElement) {
                    $tag = strtolower($sibling->tagName);
                    if ($tag === 'th') {
                        break;
                    }
                    if ($tag === 'td') {
                        $tdCrawler = new Crawler($sibling);
                        if ($tdCrawler->filter('table')->count() === 0) {
                            $val = $this->normalizeSpaces($tdCrawler->text('', true));
                            if (! array_key_exists($key, $pairs)) {
                                $pairs[$key] = $val;
                            }
                        }
                        break;
                    }
                }
                $sibling = $sibling->nextSibling;
            }
        });

        return $pairs;
    }

    protected function normalizeSpaces(string $text): string
    {
        $text = str_replace("\xC2\xA0", ' ', $text);

        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }

    protected function findValue(array $kv, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (array_key_exists($candidate, $kv)) {
                return $kv[$candidate];
            }
        }

        foreach ($kv as $k => $v) {
            foreach ($candidates as $candidate) {
                if (stripos($k, rtrim($candidate, ':')) !== false) {
                    return $v;
                }
            }
        }

        return null;
    }

    protected function parseCheckmarks(Crawler $crawler, string $sectionName, array $map): array
    {
        $results = [];
        foreach ($map as $canonical) {
            $results[$canonical] = false;
        }

        $targetTable = null;
        $crawler->filter('table')->each(function (Crawler $table) use (&$targetTable, $sectionName) {
            $summary = $table->attr('summary') ?? '';
            if (stripos($summary, $sectionName) !== false) {
                $targetTable = $table;
            }
        });

        if (! $targetTable) {
            $crawler->filter('table')->each(function (Crawler $table) use (&$targetTable, $sectionName) {
                $text = $table->text('', true);
                if (stripos($text, $sectionName) !== false && stripos($text, 'USDOT INFORMATION') === false) {
                    $targetTable = $table;
                }
            });
        }

        if ($targetTable) {
            $targetTable->filter('tr')->each(function (Crawler $tr) use (&$results, $map) {
                $cells = [];
                $tr->filter('td')->each(function (Crawler $td) use (&$cells) {
                    if ($td->filter('table')->count() === 0) {
                        $cells[] = $this->normalizeSpaces($td->text('', true));
                    }
                });

                for ($i = 0; $i < count($cells) - 1; $i++) {
                    if (strtoupper($cells[$i]) === 'X') {
                        foreach ($map as $saferLabel => $canonical) {
                            if (stripos($cells[$i + 1], $saferLabel) !== false) {
                                $results[$canonical] = true;
                            }
                        }
                    }
                }
            });
        }

        return $results;
    }

    protected function parseAuthorityNumbers(?string $raw): array
    {
        if (! $raw) {
            return [null, null, null];
        }

        $mc = null;
        $mx = null;
        $ff = null;

        if (preg_match('/MC[-\s]*(\d+)/i', $raw, $m)) {
            $mc = 'MC-'.$m[1];
        }
        if (preg_match('/MX[-\s]*(\d+)/i', $raw, $m)) {
            $mx = 'MX-'.$m[1];
        }
        if (preg_match('/FF[-\s]*(\d+)/i', $raw, $m)) {
            $ff = 'FF-'.$m[1];
        }

        return [$mc, $mx, $ff];
    }

    protected function parseMileageAndYear(?string $raw): array
    {
        if (! $raw) {
            return [null, null];
        }

        $mileage = null;
        $year = null;

        if (preg_match('/([\d,]+)\s*\((\d{4})\)/', $raw, $m)) {
            $mileage = (int) str_replace(',', '', $m[1]);
            $year = (int) $m[2];
        } elseif (preg_match('/([\d,]+)/', $raw, $m)) {
            $mileage = (int) str_replace(',', '', $m[1]);
        }

        return [$mileage, $year];
    }

    protected function extractDataAsOfDate(Crawler $crawler): ?string
    {
        $text = $crawler->text('', true);
        if (preg_match('/as of\s+(\d{2}\/\d{2}\/\d{4})/i', $text, $m)) {
            try {
                return Carbon::createFromFormat('m/d/Y', $m[1])->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    protected function cleanText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = $this->normalizeSpaces($value);
        if ($clean === '' || $clean === '--' || strcasecmp($clean, 'None') === 0) {
            return null;
        }

        return $clean;
    }

    protected function cleanAuthorityStatus(?string $value): ?string
    {
        $clean = $this->cleanText($value);
        if ($clean === null) {
            return null;
        }

        $clean = preg_replace('/For Licensing and Insurance details\s*click here\.?/i', '', $clean) ?? $clean;
        $clean = $this->normalizeSpaces($clean);

        return mb_substr($clean, 0, 145) ?: null;
    }

    protected function cleanAddress(?string $value): ?string
    {
        return $this->cleanText($value);
    }

    protected function cleanDigits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        return $digits === '' ? null : $digits;
    }

    protected function parseNullableInt(?string $value): ?int
    {
        if ($value === null) {
            return null;
        }
        $clean = trim(str_replace(',', '', $value));
        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return (int) $clean;
    }

    protected function parseDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        $clean = trim($value);
        if ($clean === '' || strcasecmp($clean, 'None') === 0 || strcasecmp($clean, 'N/A') === 0) {
            return null;
        }

        try {
            return Carbon::createFromFormat('m/d/Y', $clean)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
