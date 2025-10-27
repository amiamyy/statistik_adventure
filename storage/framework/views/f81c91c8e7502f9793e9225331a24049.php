<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Statistik Adventure - Game Edukasi Statistik</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-primary-600 via-primary-500 to-purple-600 min-h-screen">
    <!-- Hero Section -->
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-6xl mx-auto text-center">
            <!-- Logo & Title -->
            <div class="mb-8 animate-fade-in">
                <div class="text-8xl mb-6 animate-float">📊</div>
                <h1 class="text-6xl md:text-7xl font-bold text-white mb-4 text-shadow">
                    Statistik Adventure
                </h1>
                <p class="text-xl md:text-2xl text-white/90 mb-8">
                    Petualangan Seru Belajar Statistik untuk Indonesia
                </p>
            </div>

            <!-- Features -->
            <div class="grid md:grid-cols-3 gap-6 mb-12 animate-slide-up">
                <div class="glass rounded-2xl p-6">
                    <div class="text-4xl mb-4">🌏</div>
                    <h3 class="text-xl font-bold text-primary-900 mb-2">Data Nation</h3>
                    <p class="text-gray-700">Jelajahi Satu Data Indonesia</p>
                </div>
                <div class="glass rounded-2xl p-6">
                    <div class="text-4xl mb-4">⚙️</div>
                    <h3 class="text-xl font-bold text-primary-900 mb-2">Process Core</h3>
                    <p class="text-gray-700">Pahami GSBPM dengan Mudah</p>
                </div>
                <div class="glass rounded-2xl p-6">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-bold text-primary-900 mb-2">StatLand</h3>
                    <p class="text-gray-700">Kuasai Statistika Dasar</p>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('game.dashboard')); ?>" class="btn btn-lg bg-white text-primary-600 hover:bg-gray-100 shadow-xl transform hover:scale-105 transition-all">
                        🎮 Mulai Bermain
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-lg bg-white text-primary-600 hover:bg-gray-100 shadow-xl transform hover:scale-105 transition-all">
                        🚀 Daftar Sekarang
                    </a>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-lg glass text-white border-2 border-white hover:bg-white/20">
                        🔑 Login
                    </a>
                <?php endif; ?>
            </div>

            <!-- Stats -->
            <div class="mt-16 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">3</div>
                    <div class="text-white/80">Dunia</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">23</div>
                    <div class="text-white/80">Level</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white mb-2">100+</div>
                    <div class="text-white/80">Pertanyaan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center py-8 text-white/80">
        <p>&copy; <?php echo e(date('Y')); ?> Badan Pusat Statistik Indonesia</p>
    </div>
</body>
</html>
<?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/welcome.blade.php ENDPATH**/ ?>