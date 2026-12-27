<?php

namespace App\Services\Safer;

use Symfony\Component\DomCrawler\Crawler;

class CrashParser
{
    public function parseUs(Crawler $crawler): array
    {
        return $this->parseCrashSection($crawler, 'US');
    }

    public function parseCanadian(Crawler $crawler): array
    {
        return $this->parseCrashSection($crawler, 'CA');
    }

    protected function parseCrashSection(Crawler $crawler, string $country): array
    {
        $empty = ['fatal' => null, 'injury' => null, 'tow' => null, 'total' => null];

        $crashTables = [];
        $crawler->filter('table')->each(function (Crawler $table) use (&$crashTables) {
            if ($table->filter('table')->count() === 1) {
                $text = $table->text('', true);
                if (stripos($text, 'Fatal') !== false && stripos($text, 'Injury') !== false && stripos($text, 'Crashes') !== false) {
                    $crashTables[] = $table;
                }
            }
        });

        $target = $country === 'US' ? ($crashTables[0] ?? null) : ($crashTables[1] ?? null);
        if (! $target) {
            return $empty;
        }

        $rows = [];
        $target->filter('tr')->each(function (Crawler $tr) use (&$rows) {
            $cells = [];
            $tr->filter('th, td')->each(function (Crawler $cell) use (&$cells) {
                $cells[] = trim(preg_replace('/\s+/', ' ', str_replace("\xC2\xA0", ' ', $cell->text('', true))) ?? '');
            });
            if (! empty($cells)) {
                $rows[] = $cells;
            }
        });

        foreach ($rows as $cells) {
            if (count($cells) >= 5 && stripos($cells[0], 'Crashes') !== false) {
                return [
                    'fatal' => $this->toInt($cells[1] ?? null),
                    'injury' => $this->toInt($cells[2] ?? null),
                    'tow' => $this->toInt($cells[3] ?? null),
                    'total' => $this->toInt($cells[4] ?? null),
                ];
            }
        }

        return $empty;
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
}
