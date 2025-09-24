<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio List</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
    body {
        background: linear-gradient(to right, #3b0ca3, #8e1c7b);
    }
    h2 {
        margin-bottom: 20px;
        font-weight: 600;
        color: #343a40;
    }
    .table thead {
        background-color: #343a40;
        color: #fff;
    }
    .table tbody tr:hover {
        background-color: #f1f3f5;
    }
    .btn-add {
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 500;
    }
    .card-img {
        max-width: 100px;
        border-radius: 8px;
    }
    .portfolio-video {
        width: 100%;
        max-width: 300px;
        height: auto;
        border-radius: 8px;
    }
    .alert {
        border-radius: 10px;
    }
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
        }
        .portfolio-video {
            max-width: 100%;
        }
    }
</style>
</head>
<body>

@include('components.navbar')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #fff;">Portfolio List</h2>
        <a href="{{ route('portfolio.create') }}" class="btn btn-success btn-add">+ Add New</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Video</th>
                    <th>Link</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->description }}</td>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" class="card-img">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>
                            @if($item->video_file)
                                <video class="portfolio-video" controls>
                                    <source src="{{ asset('storage/'.$item->video_file) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <span class="text-muted">No Video</span>
                            @endif
                        </td>
                        <td>
                            @if($item->link)
                                <a href="{{ $item->link }}" target="_blank" class="text-decoration-none">Visit</a>
                            @else
                                <span class="text-muted">No Link</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('portfolio.edit', $item->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                            <form action="{{ route('portfolio.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this item?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No portfolios found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
