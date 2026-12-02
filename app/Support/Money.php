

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
