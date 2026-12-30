<?php
declare(strict_types=1);
namespace RipleysNest\UkPostcodeSdlt;
final class Calculator {
    public static function englandSdlt(int $price, string $buyer = 'standard'): int {
        $bands = ($buyer === 'ftb' && $price <= 500000)
            ? [[300000, 0.0], [500000, 0.05]]
            : [[125000, 0.0], [250000, 0.02], [925000, 0.05], [1500000, 0.10], [PHP_INT_MAX, 0.12]];
        $tax = 0.0; $prev = 0;
        foreach ($bands as [$cap, $rate]) {
            if ($price > $prev) { $tax += (min($price, $cap) - $prev) * $rate; $prev = $cap; }
        }
        if ($buyer === 'additional' && $price >= 40000) { $tax += $price * 0.05; }
        return (int) round($tax);
    }
}
