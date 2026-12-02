<?php

namespace App\Support;

use Axcore\CoreSaas\Support\Locales;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/** Language-aware date, number and label formatting shared by views, exports and mails. */
final class Fmt
{
    private const DATE = ['en_US' => 'M j, Y', 'en_GB' => 'j M Y', 'it' => 'j M Y', 'de' => 'd.m.Y', 'pt' => 'd/m/Y'];

    private const SHORT = ['en_US' => 'M j', 'en_GB' => 'j M', 'it' => 'j M', 'de' => 'j. M', 'pt' => 'j M'];

    private const LONG = ['en_US' => 'l, F j', 'en_GB' => 'l j F', 'it' => 'l j F', 'de' => 'l, j. F', 'pt' => 'l, j \d\e F'];

    private const MONTH_YEAR = ['en_US' => 'M Y', 'en_GB' => 'M Y', 'it' => 'M Y', 'de' => 'M Y', 'pt' => 'M/Y'];

    private static function pick(array $map): string
    {
        return $map[Locales::current()] ?? $map['en_US'];
    }

    private static function out(?CarbonInterface $d, string $format): string
    {
        return $d ? Carbon::instance($d)->locale(Locales::base())->translatedFormat($format) : '';
    }

    /** "Jun 5, 2026" / "5 Jun 2026" / "05.06.2026" / "05/06/2026". */
    public static function date(?CarbonInterface $d): string
    {
        return self::out($d, self::pick(self::DATE));
    }

    /** "Jun 5" / "5 Jun". */
    public static function short(?CarbonInterface $d): string
    {
        return self::out($d, self::pick(self::SHORT));
    }

    /** "Friday, June 5" / "Friday 5 June". */
    public static function long(?CarbonInterface $d): string
    {
        return self::out($d, self::pick(self::LONG));
    }

    /** "Jun 2026". */
    public static function monthYear(?CarbonInterface $d): string
    {
        return self::out($d, self::pick(self::MONTH_YEAR));
    }

    /** Month abbreviation for chart axes. */
    public static function month(?CarbonInterface $d): string
    {
        return self::out($d, 'M');
    }

    public static function time(?CarbonInterface $d): string
    {
        return self::out($d, Locales::base() === 'en' && Locales::current() === 'en_US' ? 'g:i A' : 'H:i');
    }

    public static function dateTime(?CarbonInterface $d): string
    {
        return self::date($d).' · '.self::time($d);
    }

    /** Plain integer/decimal in the language's number style. */
    public static function number(float|int $n, int $decimals = 0): string
    {
        return \Axcore\CoreSaas\Support\Currencies::number((float) $n, $decimals);
    }

    /** Translates the descriptions the app writes into the ledger ("Enrollment: X", "Renewal: X", "Pay: X"). */
    public static function ledger(?string $text): string
    {
        $text = (string) $text;
        foreach (['Enrollment: ' => 'Enrollment: :name', 'Renewal: ' => 'Renewal: :name', 'Pay: ' => 'Pay: :name'] as $prefix => $key) {
            if (str_starts_with($text, $prefix)) {
                return __($key, ['name' => substr($text, strlen($prefix))]);
            }
        }

        return $text;
    }

    /** Translated pay-frequency / category style labels keyed by a stored slug. */
    public static function slug(string $slug): string
    {
        return __(ucfirst($slug));
    }
}
