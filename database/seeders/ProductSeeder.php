<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Chocolate Chip Cookies',
            'price' => 25000,
            'stock' => 50,
            'description' => 'Cookies coklat chip yang lezat dan renyah.',
            'is_best_seller' => true,
        ]);

        Product::create([
            'name' => 'Oatmeal Raisin Cookies',
            'price' => 22000,
            'stock' => 30,
            'description' => 'Cookies oatmeal dengan kismis yang sehat.',
            'is_best_seller' => false,
        ]);
    }
}
