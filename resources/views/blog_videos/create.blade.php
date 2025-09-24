<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Video</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
    body {
        background: linear-gradient(to right, #3b0ca3, #8e1c7b);
    }
    </style>


</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4">Add Blog Video</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<form action="{{ route('blog.videos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Title</label>
        <input type="text" name="title" required>
    </div>

    <div>
        <label>Video</label>
        <input type="file" name="video" accept="video/*" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description"></textarea>
    </div>

    <button type="submit">Upload Video</button>
</form>

>
</div>

</body>
</html>
