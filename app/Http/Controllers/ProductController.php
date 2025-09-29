<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(Request $request, Product $product)
    {
        // Eager load reviews with user
        $product->load(['reviews' => function ($q) {
            $q->latest()->with('user');
        }]);

        // If request wants JSON (API call)
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        }

        // Otherwise, return Blade view
        return view('products.show', compact('product'));
    }
}
