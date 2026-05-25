<?php

namespace Database\Seeders;

use App\Models\MarketRate;
use App\Models\Category;
use Illuminate\Database\Seeder;

class MarketRateSeeder extends Seeder
{
    public function run(): void
    {
        $grains = Category::where('slug', 'grains')->first();
        $vegetables = Category::where('slug', 'vegetables')->first();
        $pulses = Category::where('slug', 'pulses')->first();
        $oilseeds = Category::where('slug', 'oilseeds')->first();
        $spices = Category::where('slug', 'spices')->first();

        $rates = [
            // Punjab
            ['crop_name' => 'Wheat', 'category_id' => $grains?->id, 'mandi_name' => 'Ludhiana Mandi', 'state' => 'Punjab', 'min_price' => 2100, 'max_price' => 2400, 'modal_price' => 2275, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Rice (Basmati)', 'category_id' => $grains?->id, 'mandi_name' => 'Amritsar Mandi', 'state' => 'Punjab', 'min_price' => 3500, 'max_price' => 4200, 'modal_price' => 3850, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Mustard', 'category_id' => $oilseeds?->id, 'mandi_name' => 'Ludhiana Mandi', 'state' => 'Punjab', 'min_price' => 5000, 'max_price' => 5800, 'modal_price' => 5400, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Potato', 'category_id' => $vegetables?->id, 'mandi_name' => 'Jalandhar Mandi', 'state' => 'Punjab', 'min_price' => 800, 'max_price' => 1200, 'modal_price' => 1000, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Moong Dal', 'category_id' => $pulses?->id, 'mandi_name' => 'Amritsar Mandi', 'state' => 'Punjab', 'min_price' => 7000, 'max_price' => 7800, 'modal_price' => 7400, 'unit' => 'per quintal', 'date' => '2025-01-10'],

            // Maharashtra
            ['crop_name' => 'Wheat', 'category_id' => $grains?->id, 'mandi_name' => 'Pune Mandi', 'state' => 'Maharashtra', 'min_price' => 2200, 'max_price' => 2500, 'modal_price' => 2350, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Onion', 'category_id' => $vegetables?->id, 'mandi_name' => 'Nashik Mandi', 'state' => 'Maharashtra', 'min_price' => 1500, 'max_price' => 2200, 'modal_price' => 1800, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Turmeric', 'category_id' => $spices?->id, 'mandi_name' => 'Sangli Mandi', 'state' => 'Maharashtra', 'min_price' => 8000, 'max_price' => 12000, 'modal_price' => 10000, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Soybean', 'category_id' => $oilseeds?->id, 'mandi_name' => 'Latur Mandi', 'state' => 'Maharashtra', 'min_price' => 4500, 'max_price' => 5200, 'modal_price' => 4850, 'unit' => 'per quintal', 'date' => '2025-01-10'],
            ['crop_name' => 'Tur Dal', 'category_id' => $pulses?->id, 'mandi_name' => 'Pune Mandi', 'state' => 'Maharashtra', 'min_price' => 6500, 'max_price' => 7500, 'modal_price' => 7000, 'unit' => 'per quintal', 'date' => '2025-01-10'],
        ];

        foreach ($rates as $rate) {
            MarketRate::create(array_merge($rate, ['source' => 'manual']));
        }
    }
}
