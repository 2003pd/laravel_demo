<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>devid - Marketing Specialist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/team.css') }}" rel="stylesheet">
</head>
<body>

    @include('components.navbar')

    <header class="text-center py-5" style="background: linear-gradient(to right, #db11e2ff, #bc0de7ff); color: white;">
        <h1>devid - Marketing Specialist</h1>
        <p>Driving brand awareness and engagement through innovative marketing strategies.</p>
    </header>

    <section class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <h2>About devid</h2>
                <p>devid is a results-driven marketing specialist with a passion for creating impactful marketing campaigns. With a keen understanding of market trends and consumer behavior, he develops strategies that resonate with target audiences.</p>
            </div>
            <div class="col-md-6">
                <h2>Contact devid</h2>
                <form action="/contact" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Your Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    @include('components.footer')
</body>
</html>
