<!DOCTYPE html>
<html>
<head>
    <title>Edit Portfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
    body {
        background: linear-gradient(to right, #3b0ca3, #8e1c7b);
    }
    </style>    



</head>
<body class="bg-light p-5">

<div class="container">
    <h2 style="color: #fff;">Edit Portfolio</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title:</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $portfolio->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control">{{ old('description', $portfolio->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Current Image:</label><br>
            @if($portfolio->image)
                <img src="{{ asset('storage/'.$portfolio->image) }}" width="100" class="mb-2">
            @else
                <p>No Image</p>
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Current Video:</label><br>
            @if($portfolio->video_file)
                <video width="150" controls class="mb-2">
                    <source src="{{ asset('storage/'.$portfolio->video_file) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            @else
                <p>No Video</p>
            @endif
            <input type="file" name="video_file" class="form-control">
        </div>

        <div class="mb-3">
            <label>Link:</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $portfolio->link) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
