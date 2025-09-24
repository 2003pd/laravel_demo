<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Mission</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="{{ asset('css/mission.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    @include('components.navbar')
    <!-- Mission Section -->
    <div class="container mission-header">
        <h1>Our Mission</h1>
        <p>We aim to deliver the best products and services for our customers worldwide.</p>
    </div>

    <div class="container mission-container text-center">
        <h2>Core Values</h2>
        <p>Innovation, Integrity, Customer Satisfaction, and Teamwork are the pillars of everything we do.</p>
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="p-3 bg-primary text-white rounded shadow-sm">
                    <h5>Innovation</h5>
                    <p>We constantly improve and innovate to provide the best solutions.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-3 bg-success text-white rounded shadow-sm">
                    <h5>Integrity</h5>
                    <p>Honesty and transparency guide our actions in every project.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-3 bg-warning text-dark rounded shadow-sm">
                    <h5>Customer Satisfaction</h5>
                    <p>Your happiness is our top priority, always going the extra mile.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('components.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
