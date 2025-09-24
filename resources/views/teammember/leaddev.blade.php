<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lead Web Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .profile-header {
            background: linear-gradient(135deg, #3b0ca3, #8e1c7b);
            color: #fff;
            padding: 60px 20px;
            text-align: center;
        }
        .profile-header img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            margin-bottom: 15px;
        }
        .skills-badge {
            margin: 4px;
            font-size: 1rem;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
        .card-body {
            background: #fff;
        }
        .card-title {
            color: #3b0ca3;
        }
        .btn-primary {
            background: #ad0fc2ff;
            border: none;
        }
        .btn-primary:hover {
            background: #8e1c7b;
        }

    </style>
</head>
<body>

    @include('components.navbar')

    <!-- Header Section -->
    <section class="profile-header">
       <img src="https://i.pravatar.cc/120?img=2" alt="Michael - Lead Developer">
        <h1 class="display-5 fw-bold">John Doe</h1>
        <p class="lead mb-0">Lead Web Developer</p>
    </section>

    <!-- About Section -->
    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">About Me</h2>
                <p class="text-muted">
                    I am a passionate <strong>Lead Web Developer</strong> with over 7 years of experience building modern, scalable, and high-performance web applications. 
                    I specialize in full-stack development using technologies such as <strong>Laravel, React, Vue.js, Node.js</strong> and cloud deployment platforms.
                </p>
                <p class="text-muted">
                    I love mentoring junior developers, architecting clean solutions, and transforming complex problems into user-friendly web experiences.
                </p>
            </div>
            <div class="col-md-6 text-center">
               <img src="https://i.pravatar.cc/500?img=2" class="img-fluid rounded shadow" alt="Developer at work">
            </div>
        </div>
    </div>

    <!-- Skills Section -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Technical Skills</h2>
            <div>
                <span class="badge bg-primary skills-badge">HTML5</span>
                <span class="badge bg-primary skills-badge">CSS3 / SASS</span>
                <span class="badge bg-primary skills-badge">JavaScript (ES6+)</span>
                <span class="badge bg-primary skills-badge">React</span>
                <span class="badge bg-primary skills-badge">Vue.js</span>
                <span class="badge bg-primary skills-badge">PHP</span>
                <span class="badge bg-primary skills-badge">Laravel</span>
                <span class="badge bg-primary skills-badge">MySQL</span>
                <span class="badge bg-primary skills-badge">REST API</span>
                <span class="badge bg-primary skills-badge">Docker</span>
                <span class="badge bg-primary skills-badge">AWS / Cloud</span>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <div class="container my-5">
        <h2 class="fw-bold mb-4 text-center">Professional Experience</h2>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Lead Web Developer – XYZ Tech Solutions</h5>
                <p class="card-text text-muted mb-1"><small>2019 – Present</small></p>
                <ul class="mb-0">
                    <li>Architected and led development of enterprise-grade web applications for multiple clients.</li>
                    <li>Managed a team of 6 developers and conducted code reviews & performance optimizations.</li>
                    <li>Integrated modern DevOps practices for smooth deployment and CI/CD pipelines.</li>
                </ul>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Full-Stack Developer – ABC Web Agency</h5>
                <p class="card-text text-muted mb-1"><small>2016 – 2019</small></p>
                <ul class="mb-0">
                    <li>Developed custom websites and web apps with Laravel & Vue.js.</li>
                    <li>Collaborated with designers and project managers to deliver high-quality projects on time.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="py-5 text-center" style="background: #3b0ca3; color: #fff;">
        <h2 class="fw-bold">Let’s Work Together</h2>
        <p class="lead">Looking for a skilled web developer to bring your project to life? Reach out today!</p>
        <a href="mailto:john.doe@example.com" class="btn btn-light btn-lg mt-2">Contact Me</a>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
