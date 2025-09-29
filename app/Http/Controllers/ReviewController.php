<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $review = $product->reviews()->create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review added successfully',
                'data' => $review
            ], 201);
        }

        return back()->with('success', 'Thanks — your review was posted.');
    }
}
