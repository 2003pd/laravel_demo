<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Cool 3D Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <style>
        .card-3d {
            transform-style: preserve-3d;
            transition: transform 0.6s ease, opacity 0.5s ease;
        }
        .card-3d:hover {
            transform: rotateY(10deg) rotateX(5deg) scale(1.02);
        }
        .btn-3d {
            transition: all 0.3s ease;
            transform: translateZ(20px);
        }
        .btn-3d:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-r from-indigo-900 via-purple-900 to-pink-900 min-h-screen flex flex-col items-center justify-center text-white font-sans">

    <div class="text-center mb-10">
        <h1 class="text-5xl font-extrabold drop-shadow-lg">Welcome, {{ auth()->user()->name }}</h1>
        <p class="mt-3 text-lg opacity-80">Manage your users </p>
    </div>

    <!-- Alpine.js state -->
    <div x-data="{ showUsers: false }" class="w-full flex flex-col items-center">

        <!-- Toggle Button -->
        <button 
            @click="showUsers = !showUsers" 
            class="btn-3d bg-green-500 hover:bg-green-600 text-black font-bold px-6 py-3 rounded-xl mb-8">
            <span x-text="showUsers ? '🙈 Hide Users' : '👥 Show Users'"></span>
        </button>

        <!-- Users Section -->
        <div 
            x-show="showUsers" 
            x-transition:enter="transition transform duration-700 ease-out"
            x-transition:enter-start="opacity-0 -translate-y-10 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition transform duration-500 ease-in"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-10 scale-90"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 w-11/12 max-w-6xl"
        >
            @foreach(\App\Models\User::all() as $user)
                <div class="card-3d bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-6 shadow-xl">
                    <h2 class="text-xl font-semibold mb-2">{{ $user->email }}</h2>
                    <div class="flex gap-4 mt-4">
                        <a href="{{ route('user.edit', $user->id) }}" 
                           class="btn-3d bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn-3d bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST" class="mt-12">
            @csrf
            <button type="submit" class="btn-3d bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-6 py-3 rounded-xl">
                🚪 Logout
            </button>
           <a href="/about" class="btn-3d bg-yellow-500 hover:bg-yellow-600 text-black font-bold px-6 py-3 rounded-xl">
               👤 About
           </a>
        </form>
    </div>

</body>
</html>
