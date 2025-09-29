<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // ← ADD THIS LINE

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Demo Phone',
            'description' => 'This is a demo product for testing reviews.',
        ]);

        Product::create([
            'name' => 'Demo Laptop',
            'description' => 'High performance demo laptop for testing.',
        ]);
    }
}
