<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Grains' => ['Wheat', 'Rice', 'Maize', 'Millet'],
            'Vegetables' => ['Potatoes', 'Tomatoes', 'Onions', 'Carrots'],
            'Fruits' => ['Apples', 'Oranges', 'Bananas', 'Mangoes'],
            'Pulses' => ['Moong Dal', 'Chana Dal', 'Toor Dal', 'Urad Dal'],
            'Spices' => ['Turmeric', 'Cumin', 'Coriander', 'Chilli'],
            'Dairy' => ['Milk', 'Paneer', 'Ghee'],
            'Oilseeds' => ['Mustard', 'Sunflower', 'Soybean'],
            'Sugarcane' => [],
            'Herbs' => ['Mint', 'Coriander Leaves', 'Curry Leaves'],
        ];

        foreach ($categories as $parentName => $subCategories) {
            $parent = Category::create([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
            ]);

            foreach ($subCategories as $subName) {
                Category::create([
                    'name' => $subName,
                    'slug' => Str::slug($subName),
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
