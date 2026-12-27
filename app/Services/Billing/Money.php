<?php

namespace App\Services\Billing;

/**
 * Decimal-safe integer micro-unit arithmetic helper.
 * 1 USD = 100,000 micro-units (supports up to 5 decimal places, e.g. $0.05000 = 5,000).
 */
class Money
{
    public const SCALE = 100000;

    public static function toMicro(string|int|float $amount): int
    {
        $str = trim((string) $amount);
        if ($str === '' || ! is_numeric($str)) {
            return 0;
        }

        $negative = str_starts_with($str, '-');
        if ($negative) {
            $str = substr($str, 1);
        }

        [$whole, $frac] = array_pad(explode('.', $str, 2), 2, '');
        $wholeInt = (int) ($whole === '' ? 0 : $whole);
        $fracPadded = substr(str_pad($frac, 6, '0'), 0, 6);
        $micro = ($wholeInt * self::SCALE) + (int) round(((int) $fracPadded) / 10);

        return $negative ? -$micro : $micro;
    }

    public static function toCents(int $micro): int
    {
        return (int) round($micro / 1000);
    }

    public static function centsToMicro(int $cents): int
    {
        return $cents * 1000;
    }

    public static function formatDecimal(int $micro, int $decimals = 2): string
    {
        $negative = $micro < 0;
        $abs = abs($micro);

        if ($decimals === 5) {
            $whole = intdiv($abs, self::SCALE);
            $rem = str_pad((string) ($abs % self::SCALE), 5, '0', STR_PAD_LEFT);

            return ($negative ? '-' : '').$whole.'.'.$rem;
        }

        $cents = (int) round($abs / 1000);
        $whole = intdiv($cents, 100);
        $rem = str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);

        return ($negative ? '-' : '').$whole.'.'.$rem;
    }

    public static function formatUsd(int $micro, int $decimals = 2): string
    {
        $negative = $micro < 0;
        $formatted = self::formatDecimal(abs($micro), $decimals);

        return ($negative ? '-$' : '$').$formatted;
    }
}
