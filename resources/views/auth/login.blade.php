<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Lens Zoom</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            margin: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        

        .buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
        }

        .buttons .primary {
            background: black;
            color: white;
        }

        .buttons .secondary {
            background: #eee;
        }

        /* Login form styling */
        .login-container {
            max-width: 400px;
            width: 100%;
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .login-container input, .login-container button {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .login-container button {
            background: #007bff;
            color: white;
            border: none;
        }

        .login-container button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

    <!-- Login Form -->
    <div class="login-container">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <h2>Login</h2>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <a href="{{ route('register.form') }}">Create Account</a>
           <a href="/"><button type="button">Home</button></a>
        </form>
    </div>

   

</body>
</html>
