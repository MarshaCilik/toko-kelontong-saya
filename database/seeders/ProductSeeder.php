<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'category_id' => 2,
            'name'        => 'Aqua',
            'price'       => 3000,
            'stock'       => 10,
        ]);

        Product::create([
            'category_id' => 1,
            'name'        => 'Tictac',
            'price'       => 500,
            'stock'       => 20,
        ]);

        Product::create([
            'category_id' => 1,
            'name'        => 'Makaroni',
            'price'       => 2000,
            'stock'       => 7,
        ]);
    }
}
