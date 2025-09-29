<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/about.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="/">The Genius Gen</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="/contact/contact">Contact us</a></li>
           <li class="nav-item">
    <a class="nav-link" href="{{ route('blog.videos') }}">Blog Videos</a>
</li>

              <li class="nav-item"><a class="nav-link" href="/portfolio">portfolio</a></li>
                <li class="nav-item"><a class="nav-link" href="/files/upload">Post</a></li>
                  <li class="nav-item"><a class="nav-link" href="/products/3">Review</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- About Section -->
   <div class="container mt-5">
    <div class="about-header text-center">
        <h1>About Us</h1>
        <p>Discover our mission, vision, and the amazing team behind our success.</p>
    </div>

    <div class="row mt-5 justify-content-center">
        <!-- Card 1: Mission -->
        <div class="col-md-4 mb-4">
            <a href="/mission" class="text-decoration-none">
                <div class="about-card border p-4 rounded shadow-sm h-100">
                    <div class="card-content">
                        <h3>Creative Minds</h3>
                        <img src="images/aboutslide3.jpg" alt="Mission Image" class="img-fluid mb-3">
                        <p>We aim to deliver the best products and services for our customers worldwide.</p>
                        <h2>Our mission</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 2: Vision -->
        <div class="col-md-4 mb-4">
            <a href="/vision" class="text-decoration-none">
                <div class="about-card border p-4 rounded shadow-sm h-100">
                    <div class="card-content">
                        <h3>Connected Souls</h3>
                        <img src="images/aboutslide1.jpg" alt="Mission Image" class="img-fluid mb-3">
                        <p>To innovate and lead the industry with creativity and dedication.</p>
                        <h2>Our vision</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card 3: Team -->
        <div class="col-md-4 mb-4">
            <a href="/team" class="text-decoration-none">
                <div class="about-card border p-4 rounded shadow-sm h-100">
                    <div class="card-content">
                        <h3>Trendsetters</h3>
                        <img src="images/aboutslide2.jpg" alt="Mission Image" class="img-fluid mb-3">
                        <p>Our team of experts is passionate, talented, and committed to excellence.</p>
                        <h2>Our team</h2>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

        </div>
    </div>

    @include('components.carousel')
    @include('components.footer')

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
