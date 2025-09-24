<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>3D Contact Form</title>
<link href="{{ asset('css/contactus.css') }}" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Contact Us</h1>

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit">Send</button>
    </form>

    @if(session('success'))
        <p class="success-message">{{ session('success') }}</p>
    @endif

    <a href="/">Back toooooo Home</a>
</div>

<!-- <script>
  // Add small interactive tilt effect based on mouse position
  const container = document.querySelector('.container');
  document.addEventListener('mousemove', e => {
    const x = (window.innerWidth / 2 - e.pageX) / 25;
    const y = (window.innerHeight / 2 - e.pageY) / 25;
    container.style.transform = `rotateY(${-x}deg) rotateX(${y}deg)`;
  });
</script> -->

</body>
</html>
