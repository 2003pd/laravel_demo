<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #3b0ca3, #8e1c7b);
        }
            .card {
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .card-title {
                font-size: 1.5rem;
                font-weight: bold;
                margin-bottom: 20px;
            }
            .form-label {
                font-weight: 500;
            }
            .btn-primary {
                background-color: #3b0ca3;
                border: none;
            }
            .btn-primary:hover {
                background-color: #8e1c7b;
            }

        </style>
</head>
@include('components.navbar')

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center">Upload Your Post</h3>
                    <p class="text-muted text-center">Allowed file types: jpg, jpeg, png, gif, pdf, docx, txt</p>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Error Message -->
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Upload Form -->
                    <form action="/files/upload" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="file" class="form-label">Select File</label>
                            <input class="form-control" type="file" name="file" id="file" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Upload</button>
                    </form>

                    <div class="mt-3 text-center">
                       
                       <a href="/files" class="text-decoration-none"><button type="submit" class="btn btn-primary w-100">show post</button></a>


                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('components.footer')

<!-- Bootstrap JS (optional, for interactive components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
