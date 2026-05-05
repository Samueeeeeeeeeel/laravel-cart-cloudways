<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // IMPORTANTE: Debes importar el modelo Product

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Product 1',
                'details' => 'Details of Product 1',
                'descriptions' => 'Description of Product 1',
                'brand' => 'Brand A',
                'price' => 19.99,
                'shiping_cost' => 4.99,
                'image' => 'product1.jpg',
            ],
            [
                'name' => 'Product 2',
                'details' => 'Details of Product 2',
                'descriptions' => 'Description of Product 2',
                'brand' => 'Brand B',
                'price' => 29.99,
                'shiping_cost' => 5.99,
                'image' => 'product2.jpg',
            ],
        ];

        foreach ($products as $key => $value) {
            Product::create($value); // Esto inserta los datos en MySQL
        }
    }
}