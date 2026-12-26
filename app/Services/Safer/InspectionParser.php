<?php

namespace App\Services\Safer;

use Carbon\Carbon;
use Symfony\Component\DomCrawler\Crawler;

class InspectionParser
{
    public function parseUs(Crawler $crawler): array
    {
        return $this->parseInspectionSection($crawler, 'US');
    }

    public function parseCanadian(Crawler $crawler): array
    {
        return $this->parseInspectionSection($crawler, 'CA');
    }

    protected function parseInspectionSection(Crawler $crawler, string $country): array
    {
        $heading = $country === 'US'
            ? 'US Inspection results'
            : 'Canadian Inspection results';

        $table = $this->findTableAfterText($crawler, $heading);
        if (! $table) {
            return [
                'total_inspections' => null,
                'vehicle_inspections' => null,
                'driver_inspections' => null,
                'hazmat_inspections' => null,
                'iep_inspections' => null,
                'vehicle_oos' => null,
                'driver_oos' => null,
                'hazmat_oos' => null,
                'vehicle_oos_pct' => null,
                'driver_oos_pct' => null,
                'hazmat_oos_pct' => null,
                'national_vehicle_oos_pct' => null,
                'national_driver_oos_pct' => null,
                'national_hazmat_oos_pct' => null,
                'reference_date' => null,
            ];
        }

        $rows = $this->extractRows($table);
        $data = [
            'total_inspections' => null,
            'vehicle_inspections' => null,
            'driver_inspections' => null,
            'hazmat_inspections' => null,
            'iep_inspections' => null,
            'vehicle_oos' => null,
            'driver_oos' => null,
            'hazmat_oos' => null,
            'vehicle_oos_pct' => null,
            'driver_oos_pct' => null,
            'hazmat_oos_pct' => null,
            'national_vehicle_oos_pct' => null,
            'national_driver_oos_pct' => null,
            'national_hazmat_oos_pct' => null,
            'reference_date' => $this->extractReferenceDate($crawler, $heading),
        ];

        // Columns: [Label, Vehicle, Driver, Hazmat, IEP?]
        foreach ($rows as $cells) {
            if (count($cells) < 3) {
                continue;
            }

            $label = strtolower($cells[0]);
            if (str_contains($label, 'inspections') && ! str_contains($label, 'out of service')) {
                $data['vehicle_inspections'] = $this->toInt($cells[1] ?? null);
                $data['driver_inspections'] = $this->toInt($cells[2] ?? null);
                $data['hazmat_inspections'] = $this->toInt($cells[3] ?? null);
                $data['iep_inspections'] = $this->toInt($cells[4] ?? null);
                $parts = array_filter([
                    $data['vehicle_inspections'],
                    $data['driver_inspections'],
                    $data['hazmat_inspections'],
                    $data['iep_inspections'],
                ], fn ($v) => $v !== null);
                $data['total_inspections'] = count($parts) > 0 ? array_sum($parts) : null;
            } elseif (str_contains($label, 'out of service') && ! str_contains($label, '%')) {
                $data['vehicle_oos'] = $this->toInt($cells[1] ?? null);
                $data['driver_oos'] = $this->toInt($cells[2] ?? null);
                $data['hazmat_oos'] = $this->toInt($cells[3] ?? null);
            } elseif (str_contains($label, 'out of service %')) {
                $data['vehicle_oos_pct'] = $this->toPercent($cells[1] ?? null);
                $data['driver_oos_pct'] = $this->toPercent($cells[2] ?? null);
                $data['hazmat_oos_pct'] = $this->toPercent($cells[3] ?? null);
            } elseif (str_contains($label, 'nat\'l average') || str_contains($label, 'national average')) {
                $data['national_vehicle_oos_pct'] = $this->toPercent($cells[1] ?? null);
                $data['national_driver_oos_pct'] = $this->toPercent($cells[2] ?? null);
                $data['national_hazmat_oos_pct'] = $this->toPercent($cells[3] ?? null);
            }
        }

        return $data;
    }

    protected function findTableAfterText(Crawler $crawler, string $needle): ?Crawler
    {
        $tables = $crawler->filter('table');
        foreach ($tables as $node) {
            $tableCrawler = new Crawler($node);
            $text = $tableCrawler->text('', true);
            if (stripos($text, $needle) !== false) {
                $nested = $tableCrawler->filter('table');
                if ($nested->count() > 0) {
                    foreach ($nested as $child) {
                        $c = new Crawler($child);
                        if (stripos($c->text('', true), 'Inspections') !== false && stripos($c->text('', true), 'Vehicle') !== false) {
                            return $c;
                        }
                    }
                }
                if (stripos($text, 'Inspections') !== false && stripos($text, 'Vehicle') !== false) {
                    return $tableCrawler;
                }
            }
        }

        return null;
    }

    protected function extractRows(Crawler $table): array
    {
        $rows = [];
        $table->filter('tr')->each(function (Crawler $tr) use (&$rows) {
            $cells = [];
            $tr->filter('th, td')->each(function (Crawler $cell) use (&$cells) {
                $cells[] = trim(preg_replace('/\s+/', ' ', $cell->text('', true)) ?? '');
            });
            if (! empty($cells)) {
                $rows[] = $cells;
            }
        });

        return $rows;
    }

    protected function extractReferenceDate(Crawler $crawler, string $heading): ?string
    {
        $fullText = $crawler->text('', true);
        if (preg_match('/'.preg_quote($heading, '/').'.*?(\d{2}\/\d{2}\/\d{4})/is', $fullText, $m)) {
            try {
                return Carbon::createFromFormat('m/d/Y', $m[1])->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    protected function toInt(?string $value): ?int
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

    protected function toPercent(?string $value): ?float
    {
        if ($value === null) {
            return null;
        }
        $clean = trim(str_replace(['%', ','], '', $value));
        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return round((float) $clean, 2);
    }
}
