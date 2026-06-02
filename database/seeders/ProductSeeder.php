<?php

namespace Database\Seeders;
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
            'name' => 'Mahasiswa 1',
            'description' => 'Description for product 1',
            'price' => 10.00,
        ]);

        Product::create([
            'name' => 'Mahasiswa 2',
            'description' => 'Description for product 2',
            'price' => 20.00,
        ]);

    }
}   