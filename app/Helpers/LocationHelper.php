<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class LocationHelper
{
    /**
     * Filter products by city (simple string match).
     */
    public static function filterByCity(Builder $query, string $city): Builder
    {
        return $query->where('city', 'LIKE', "%{$city}%");
    }

    /**
     * Filter products by state (simple string match).
     */
    public static function filterByState(Builder $query, string $state): Builder
    {
        return $query->where('state', 'LIKE', "%{$state}%");
    }
}
