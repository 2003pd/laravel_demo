<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Product;


class ReviewController extends Controller
{
public function __construct()
{
$this->middleware('auth:sanctum')->only('store');
}


public function store(StoreReviewRequest $request, Product $product)
{
$data = $request->validated();
$data['user_id'] = $request->user()->id;


$review = $product->reviews()->create($data);


return new ReviewResource($review->load('user'));
}
}