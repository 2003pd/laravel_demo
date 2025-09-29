<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-900 via-purple-900 to-pink-900 min-h-screen flex items-center justify-center text-white">

    <form action="{{ route('register') }}" method="POST" class="bg-white/10 backdrop-blur-lg p-8 rounded-xl w-96">
        @csrf
        <h1 class="text-2xl font-bold mb-4 text-center">Register</h1>

        <input type="text" name="name" placeholder="Name" class="w-full mb-3 p-2 rounded text-black" required>
        <input type="email" name="email" placeholder="Email" class="w-full mb-3 p-2 rounded text-black" required>
        <input type="password" name="password" placeholder="Password" class="w-full mb-3 p-2 rounded text-black" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" class="w-full mb-3 p-2 rounded text-black" required>

        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 py-2 rounded font-bold">Register</button>
        <p class="mt-4 text-center text-sm">Already have an account? <a href="{{ route('login') }}" class="underline">Login</a></p>
    </form>

</body>
</html>
