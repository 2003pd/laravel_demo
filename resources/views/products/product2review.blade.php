<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Review Product 2</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h1>Review Product 2</h1>

@auth
<form method="POST" action="{{ url('/api/products/2/reviews') }}">
@csrf
<label>Rating
<select name="rating" required>
@for($i=5; $i>=1; $i--)
<option value="{{ $i }}">{{ $i }}</option>
@endfor
</select>
</label>
<br>
<label>Title <input type="text" name="title" maxlength="255"></label>
<br>
<label>Review <textarea name="body" required></textarea></label>
<br>
<button type="submit">Submit Review to Product 2</button>
</form>
@else
<p><a href="{{ route('login') }}">Login</a> to submit review.</p>
@endauth

</body>
</html>
