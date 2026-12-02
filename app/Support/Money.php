<?php

namespace App\Support;

use Axcore\CoreSaas\Support\Currencies;
use Axcore\CoreSaas\Support\Locales;
use Axcore\CoreSaas\Support\Pdf;
use Axcore\CoreSaas\Support\Tenant;

final class Money
{
    /** "$1,234.50" in English, "1.234,50 €" in it/de/pt; PKR and INR have no decimals. */
    public static function format(float $amount, ?string $currency = null): string
    {
        return Pdf::money($amount, $currency ?? (Tenant::current()?->currency ?: 'USD'));
    }

    public static function symbol(?string $currency = null): string
    {
        return Currencies::symbol($currency ?? Tenant::current()?->currency);
    }

    /** Decimal places for the active currency (PKR and INR are shown without decimals). */
    public static function decimals(?string $currency = null): int
    {
        return Currencies::ALL[Currencies::normalize($currency ?? Tenant::current()?->currency)][3];
    }

    /** Round "nice" axis maximum and step for charts. */
    public static function niceScale(float $max, int $ticks = 4): array
    {
        if ($max <= 0) {
            return ['max' => $ticks, 'step' => 1];
        }

        $raw = $max / $ticks;
        $mag = 10 ** floor(log10($raw));
        $norm = $raw / $mag;
        $nice = $norm <= 1 ? 1 : ($norm <= 2 ? 2 : ($norm <= 2.5 ? 2.5 : ($norm <= 5 ? 5 : 10)));
        $step = $nice * $mag;

        return ['max' => $step * $ticks, 'step' => $step];
    }

    public static function short(float $value): string
    {
        $abs = abs($value);

        return match (true) {
            $abs >= 1_000_000 => self::compact($value / 1_000_000).'M',
            $abs >= 1_000 => self::compact($value / 1_000).'k',
            default => Currencies::number(round($value)),
        };
    }

    private static function compact(float $v): string
    {
        $v = round($v, 1);

        return Currencies::number($v, floor($v) == $v ? 0 : 1);
    }

    /** Text placed before an animated KPI number: "$" in English, nothing in it/de/pt (symbol follows the number). */
    public static function prefix(?string $currency = null): string
    {
        if (Locales::base() !== 'en') {
            return '';
        }
        $sym = self::symbol($currency);

        return $sym.(strlen($sym) > 1 || $sym === '₹' ? ' ' : '');
    }

    public static function suffix(?string $currency = null): string
    {
        return Locales::base() === 'en' ? '' : "\u{00A0}".self::symbol($currency);
    }
}
