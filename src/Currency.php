<?php
namespace App;

class Currency
{
    public static function convert(float $euros, string $currency, array $raw): float
    {
        if (!isset($raw['rates'][$currency])) {
            throw new \InvalidArgumentException('Unknown currency.');
        }
        return round($euros * $raw['rates'][$currency], 2);
    }
}
