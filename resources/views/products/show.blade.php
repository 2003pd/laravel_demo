<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $product->name }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
         background: linear-gradient(to right, #3b0ca3, #8e1c7b);
    }
    h1, h2, h3 {
        color: #faf7f7ff;
    }
    ul#reviews-list {
        list-style-type: none;
        padding: 0;
    }
    ul#reviews-list li {
        border-bottom: 1px solid #ccc;
        margin-bottom: 10px;
        padding-bottom: 10px;
    }
    form label {
        display: block;
        margin-top: 10px;
    }
    form input[type="text"], form textarea, form select {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
    }
    form button {
        margin-top: 10px;
        padding: 10px 15px;
        background-color: #6e0b86ff;
        color: white;
        border: none;
        cursor: pointer;
    }
    form button:hover {
        background-color: #741177ff;
    }
</style>
</head>
<body>
@include('components.navbar')
<h1>{{ $product->name }}</h1>
<p style="color: #faf7f7ff;">{{ $product->description }}</p>

<h2>Reviews</h2>
@if(session('success'))
<div style="color:green">{{ session('success') }}</div>
@endif

<ul id="reviews-list">
@foreach($product->reviews()->with('user')->latest()->get() as $review)
<li style="color: #f3efefff;">
<strong>{{ $review->user->name }}</strong> — {{ $review->rating }}/5
<br>
<em>{{ $review->title }}</em>
<p>{{ $review->body }}</p>
<small>{{ $review->created_at->diffForHumans() }}</small>
</li>
@endforeach
</ul>

<h3>Leave a review for this product</h3>
@auth
<form id="reviewForm" method="POST" action="{{ route('reviews.store', $product) }}">
@csrf
<label style="color: #f3efefff;">Rating
<select name="rating" required>
@for($i=5; $i>=1; $i--)
<option value="{{ $i }}">{{ $i }}</option>
@endfor
</select>
</label>
<br>
<label style="color: #f7f0f0ff;">Title <input type="text" name="title" maxlength="255"></label>
<br>
<label style="color: #f3efefff;">Review <textarea name="body" required></textarea></label>
<br>
<button type="submit">Submit review</button>
</form>
@else
<p><a href="{{ route('login') }}">Login</a> to leave a review.</p>
@endauth

<hr>

@auth
<form method="GET" action="{{ route('products.show', ['product' => 4]) }}">
    <button type="submit">Go to Product 3 Review Form</button>
</form>
@else
<p><a href="{{ route('login') }}">Login</a> to submit review for Product 2.</p>
@endauth
@include('components.footer')
</body>
</html>
