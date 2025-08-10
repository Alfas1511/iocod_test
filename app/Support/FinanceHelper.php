<?php

namespace App\Support;

class FinanceHelper
{
    /**
     * funding ratio percent (0-100) rounded to 2 decimals.
     */
    public static function fundingRatio(float $funded, float $requested): float
    {
        if ($requested <= 0) return 0.0;
        return round(($funded / $requested) * 100, 2);
    }
}
