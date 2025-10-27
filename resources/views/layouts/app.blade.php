<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Statistik Adventure')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('game.dashboard') }}" class="flex items-center gap-2">
                        <span class="text-2xl">📊</span>
                        <span class="text-xl font-bold text-primary-600">Statistik Adventure</span>
                    </a>

                    @auth
                    <div class="hidden md:flex gap-6">
                        <a href="{{ route('game.dashboard') }}" class="text-gray-700 hover:text-primary-600 font-medium">
                            Dashboard
                        </a>
                        <a href="{{ route('game.worlds.index') }}" class="text-gray-700 hover:text-primary-600 font-medium">
                            Dunia
                        </a>
                        <a href="{{ route('game.leaderboard') }}" class="text-gray-700 hover:text-primary-600 font-medium">
                            Leaderboard
                        </a>
                    </div>
                    @endauth
                </div>

                @auth
                <div class="flex items-center gap-4">
                    <!-- XP & Score -->
                    <div class="hidden sm:flex items-center gap-4">
                        <div class="flex items-center gap-2 bg-primary-50 px-3 py-1.5 rounded-lg">
                            <span class="text-primary-600 font-bold">⚡ {{ auth()->user()->total_xp }}</span>
                            <span class="text-gray-600 text-sm">XP</span>
                        </div>
                        <div class="flex items-center gap-2 bg-yellow-50 px-3 py-1.5 rounded-lg">
                            <span class="text-yellow-600 font-bold">⭐ {{ auth()->user()->total_score }}</span>
                            <span class="text-gray-600 text-sm">Score</span>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 hover:bg-gray-100 px-3 py-2 rounded-lg transition">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:block font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-200" style="display: none;">
                            <a href="{{ route('game.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                👤 Profil
                            </a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                ⚙️ Admin Panel
                            </a>
                            @endif
                            <hr class="my-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                    🚪 Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen pb-12">
        <!-- Flash Messages -->
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="alert alert-error">
                ❌ {{ session('error') }}
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">Statistik Adventure</h3>
                    <p class="text-gray-400 text-sm">Game edukasi statistik untuk meningkatkan literasi data di Indonesia.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Link Cepat</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('game.dashboard') }}" class="hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('game.worlds.index') }}" class="hover:text-white">Dunia</a></li>
                        <li><a href="{{ route('game.leaderboard') }}" class="hover:text-white">Leaderboard</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <p class="text-gray-400 text-sm">
                        Email: support@statistik.go.id<br>
                        Website: https://statistik.go.id
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
                &copy; {{ date('Y') }} Badan Pusat Statistik. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
