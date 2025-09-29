<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-900 via-purple-900 to-pink-900 min-h-screen flex items-center justify-center text-white">

    <form action="{{ route('login') }}" method="POST" class="bg-white/10 backdrop-blur-lg p-8 rounded-xl w-96">
        @csrf
        <h1 class="text-2xl font-bold mb-4 text-center">Login</h1>

        <input type="email" name="email" placeholder="Email" class="w-full mb-3 p-2 rounded text-black" required>
        <input type="password" name="password" placeholder="Password" class="w-full mb-3 p-2 rounded text-black" required>

        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 py-2 rounded font-bold">Login</button>
        <p class="mt-4 text-center text-sm">Don't have an account? <a href="{{ route('register') }}" class="underline">Register</a></p>
    </form>

</body>
</html>
