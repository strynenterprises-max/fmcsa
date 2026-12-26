<?php

namespace App\Services\Safer;

use Carbon\Carbon;
use Symfony\Component\DomCrawler\Crawler;

class SafetyRatingParser
{
    public function parse(Crawler $crawler): array
    {
        $result = [
            'rating' => null,
            'rating_date' => null,
            'review_date' => null,
            'review_type' => null,
            'notes' => null,
        ];

        $tables = $crawler->filter('table');
        foreach ($tables as $node) {
            $tableCrawler = new Crawler($node);
            $text = $tableCrawler->text('', true);

            if (stripos($text, 'Safety Rating') !== false && stripos($text, 'Rating Date') !== false) {
                $tableCrawler->filter('tr')->each(function (Crawler $tr) use (&$result) {
                    $cells = [];
                    $tr->filter('th, td')->each(function (Crawler $cell) use (&$cells) {
                        $cells[] = trim(preg_replace('/\s+/', ' ', $cell->text('', true)) ?? '');
                    });

                    for ($i = 0; $i < count($cells) - 1; $i++) {
                        $label = strtolower($cells[$i]);
                        $val = $cells[$i + 1] ?? '';

                        if (str_contains($label, 'rating date')) {
                            $result['rating_date'] = $this->parseDate($val);
                        } elseif (str_contains($label, 'review date')) {
                            $result['review_date'] = $this->parseDate($val);
                        } elseif (str_contains($label, 'rating:') || $label === 'rating') {
                            $result['rating'] = $this->cleanValue($val);
                        } elseif (str_contains($label, 'type')) {
                            $result['review_type'] = $this->cleanValue($val);
                        }
                    }
                });

                break;
            }
        }

        return $result;
    }

    protected function cleanValue(?string $val): ?string
    {
        if ($val === null) {
            return null;
        }
        $clean = trim($val);
        if ($clean === '' || strcasecmp($clean, 'None') === 0 || strcasecmp($clean, 'N/A') === 0) {
            return $clean === '' ? null : $clean;
        }

        return $clean;
    }

    protected function parseDate(?string $val): ?string
    {
        if (! $val) {
            return null;
        }
        $clean = trim($val);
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
