<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Link External CSS -->
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <style>
    * {
        box-sizing: border-box; /* ensures padding doesn't break width */
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        transition: background-color 0.3s;
    }
    body.dark {
        background-color: #121212;
        color: #fff;
    }
    .container {
        background-color: #fff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        text-align: center;
        max-width: 400px;
        width: 100%;
    }
    body.dark .container {
        background-color: #1e1e1e;
    }

    /* Fix input padding */
    input {
        display: block;
        width: 100%;
        padding: 12px 15px; /* fixed padding */
        margin: 10px 0;      /* spacing between inputs */
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 16px;
        transition: border-color 0.2s, background-color 0.2s;
    }
    input:focus {
        outline: none;
        border-color: #007bff;
        background-color: #f0f8ff;
    }
    body.dark input {
        background-color: #2c2c2c;
        border: 1px solid #555;
        color: #fff;
    }

    button {
        padding: 12px 20px;
        margin-top: 15px;
        width: 100%;
        border: none;
        border-radius: 8px;
        background-color: #007bff;
        color: #fff;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.2s;
    }
    button:hover {
        background-color: #0056b3;
    }

    a {
        display: block;
        margin-top: 8px;
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }
    a:hover {
        text-decoration: underline;
    }

    #themeToggler {
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.5rem;
        border: none;
        background: none;
        cursor: pointer;
        font-size: 1.5rem;
    }
</style>

</head>

<body>
         <button id="themeToggler">🌙</button>
 

    <div class="container">
        <h2>Register</h2>  
        <!-- Theme Toggle -->

         
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

        <a href="{{ route('login.form') }}">Already have an account? Login</a>
        <a href="/">Back to Home</a>
    </div>

    <!-- Theme Toggle JS -->
    <script>
        const themeBtn = document.getElementById("themeToggler");
        let isDark = false;

        themeBtn.addEventListener("click", () => {
            isDark = document.documentElement.classList.toggle("dark");
            themeBtn.textContent = isDark ? "☀️" : "🌙";
        });
    </script>
</body>
</html>
