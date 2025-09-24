<!DOCTYPE html>
<html>
<head>
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #3b0ca3, #8e1c7b);
            
        }
        h1 {
           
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
<body>
   

<div class="container mt-5">
<div class="card bg-light p-4 rounded shadow-sm">
 <h1>Uploaded Post</h1>

    <ul>
        @foreach($files as $file)
            <li>
                <a href="{{ $file->path }}" target="_blank">{{ $file->name }}</a>
            </li>
        @endforeach
    </ul>
  

    
        

       
    </div>
    <div class="card bg-light p-4 rounded shadow-sm">
        <h2 class="mb-4">Upload New Post</h2>
        <form action="/upload" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label">Choose file</label>
                <input type="file" class="form-control" id="file" name="file" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
</body>

</html>
