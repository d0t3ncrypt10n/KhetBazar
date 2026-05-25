<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $farmer = User::where('email', 'farmer1@fairtrade.test')->first();
        if (!$farmer) return;

        $wheat = Category::where('slug', 'wheat')->first();
        $rice = Category::where('slug', 'rice')->first();
        $potatoes = Category::where('slug', 'potatoes')->first();
        $moongDal = Category::where('slug', 'moong-dal')->first();
        $oranges = Category::where('slug', 'oranges')->first();
        $turmeric = Category::where('slug', 'turmeric')->first();

        $products = [
            [
                'farmer_id' => $farmer->id,
                'category_id' => $wheat?->id,
                'title' => 'Premium Organic Wheat',
                'description' => 'Freshly harvested organic wheat from the fertile plains of Punjab. No chemical pesticides used. Ideal for chapati flour.',
                'quantity' => 500,
                'unit' => 'quintal',
                'price_per_unit' => 2300,
                'min_order_quantity' => 5,
                'harvest_date' => '2025-01-05',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
            [
                'farmer_id' => $farmer->id,
                'category_id' => $rice?->id,
                'title' => 'Basmati Rice - Grade A',
                'description' => 'Long-grain basmati rice with exceptional aroma. Aged for 6 months for the best texture. Premium quality from Amritsar region.',
                'quantity' => 200,
                'unit' => 'quintal',
                'price_per_unit' => 3900,
                'min_order_quantity' => 2,
                'harvest_date' => '2024-12-20',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
            [
                'farmer_id' => $farmer->id,
                'category_id' => $potatoes?->id,
                'title' => 'Fresh Farm Potatoes',
                'description' => 'Freshly dug potatoes, sorted and graded. Perfect for wholesale buyers. Available in bulk quantities.',
                'quantity' => 1000,
                'unit' => 'kg',
                'price_per_unit' => 12,
                'min_order_quantity' => 50,
                'harvest_date' => '2025-01-08',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
            [
                'farmer_id' => $farmer->id,
                'category_id' => $moongDal?->id,
                'title' => 'Organic Moong Dal',
                'description' => 'Organically grown moong dal, sun-dried and cleaned. High protein content. Direct from farm.',
                'quantity' => 100,
                'unit' => 'quintal',
                'price_per_unit' => 7500,
                'min_order_quantity' => 1,
                'harvest_date' => '2024-12-15',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
            [
                'farmer_id' => $farmer->id,
                'category_id' => $oranges?->id,
                'title' => 'Kinnow Oranges — Sweet',
                'description' => 'Sweet and juicy Kinnow oranges. Perfect for juice shops and retail. Packed in crates of 20kg.',
                'quantity' => 5000,
                'unit' => 'kg',
                'price_per_unit' => 35,
                'min_order_quantity' => 100,
                'harvest_date' => '2025-01-01',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
            [
                'farmer_id' => $farmer->id,
                'category_id' => $turmeric?->id,
                'title' => 'Farm-Fresh Turmeric Roots',
                'description' => 'High curcumin content turmeric roots. Available fresh or dried. Used for making haldi powder.',
                'quantity' => 300,
                'unit' => 'kg',
                'price_per_unit' => 95,
                'min_order_quantity' => 10,
                'harvest_date' => '2025-01-03',
                'address' => 'Village Rampur, Near Mandi',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
