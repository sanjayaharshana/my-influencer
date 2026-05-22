<?php

declare(strict_types=1);

namespace Modules\Payment\Support;

final class MoneyAmountParser
{
    public static function toDecimal(string $amount): float
    {
        $normalized = preg_replace('/[^\d.]/', '', $amount) ?? '';

        if ($normalized === '' || ! is_numeric($normalized)) {
            return 0.0;
        }

        return round((float) $normalized, 2);
    }

    public static function formatForPayHere(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
