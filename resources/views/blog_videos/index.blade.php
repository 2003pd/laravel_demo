<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Videos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #3b0ca3, #8e1c7b);
        }
        h1 {
            color: #fff;
            margin-bottom: 20px;
        }
        .card {
            border-radius: 10px;
            overflow: hidden;
        }
        .card video {
            width: 100%;
            height: auto;
        }
        .card-body {
            background-color: #f8f9fa;
        }
        </style>
        
</head>
@include('components.navbar')

<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Blog Videos</h1>
        <a href="{{ route('blog.videos.create') }}" class="btn btn-primary">Add New Video</a>
    </div>

    <div class="row g-4">
        @foreach($videos as $video)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <video class="card-img-top" controls>
                    <source src="{{ asset($video->video_url) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="card-body">
                    <h5 class="card-title">{{ $video->title }}</h5>
                    <p class="card-text">{{ $video->description }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@include('components.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
