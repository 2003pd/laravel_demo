<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Vision</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/vision.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    @include('components.navbar')

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <h1>Our Vision</h1>
        <p>To innovate and lead the industry with creativity and dedication.</p>
        <a href="#contact" class="btn btn-vision mt-4">Contact Us</a>
    </section>

    <!-- Services Section -->
    <section id="services" style="background: rgba(0,0,0,0.2);">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card p-4">
                        <div class="card-body">
                            <h5 class="card-title">Consulting</h5>
                            <p class="card-text">Expert guidance to help your business grow strategically and efficiently.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4">
                        <div class="card-body">
                            <h5 class="card-title">Development</h5>
                            <p class="card-text">Custom software solutions tailored to meet your specific business needs.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-4">
                        <div class="card-body">
                            <h5 class="card-title">Design</h5>
                            <p class="card-text">Innovative design solutions to create a lasting impact for your brand.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container2">
            <h2 class="section-title">Contact Us</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" placeholder="Your Name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Your Email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-vision w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fade in sections on scroll
        const sections = document.querySelectorAll('section');
        window.addEventListener('scroll', () => {
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                if(rect.top < window.innerHeight - 100){
                    section.style.opacity = 1;
                    section.style.transform = 'translateY(0)';
                    section.style.transition = 'all 1s ease-out';
                } else {
                    section.style.opacity = 0;
                    section.style.transform = 'translateY(50px)';
                }
            });
        });
    </script>
</body>
</html>
