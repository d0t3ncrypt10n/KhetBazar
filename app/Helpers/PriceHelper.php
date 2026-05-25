<?php

namespace App\Helpers;

class PriceHelper
{
    /**
     * Check if a listing price is fair (>= 85% of modal price).
     */
    public static function isFairPrice(float $listingPrice, float $modalPrice): bool
    {
        if ($modalPrice <= 0) {
            return true;
        }

        return $listingPrice >= ($modalPrice * 0.85);
    }

    /**
     * Convert quantity between units.
     * Base unit: kg
     *
     * 1 quintal = 100 kg
     * 1 ton = 1000 kg
     */
    public static function convertToKg(float $quantity, string $unit): float
    {
        return match (strtolower($unit)) {
            'kg' => $quantity,
            'quintal' => $quantity * 100,
            'ton' => $quantity * 1000,
            default => $quantity,
        };
    }

    public static function convertFromKg(float $quantityInKg, string $targetUnit): float
    {
        return match (strtolower($targetUnit)) {
            'kg' => $quantityInKg,
            'quintal' => $quantityInKg / 100,
            'ton' => $quantityInKg / 1000,
            default => $quantityInKg,
        };
    }

    /**
     * Convert between any two supported units.
     */
    public static function convert(float $quantity, string $fromUnit, string $toUnit): float
    {
        $inKg = self::convertToKg($quantity, $fromUnit);
        return self::convertFromKg($inKg, $toUnit);
    }
}
