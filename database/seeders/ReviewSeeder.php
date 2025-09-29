<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        Review::create([
            'user_id' => 1,
            'product_id' => 1,
            'rating' => 5,
            'comment' => 'Amazing product! Highly recommend.',
        ]);

        Review::create([
            'user_id' => 1,
            'product_id' => 1,
            'rating' => 4,
            'comment' => 'Very good, but battery could be better.',
        ]);

        Review::create([
            'user_id' => 1,
            'product_id' => 2,
            'rating' => 5,
            'comment' => 'Excellent laptop for daily use.',
        ]);
    }
}
