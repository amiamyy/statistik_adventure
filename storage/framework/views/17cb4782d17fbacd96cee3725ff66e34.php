<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel - Statistik Adventure'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-6">
                <h1 class="text-xl font-bold">Admin Panel</h1>
                <p class="text-gray-400 text-sm">Statistik Adventure</p>
            </div>

            <nav class="flex-1 px-4 space-y-2">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-gray-700' : ''); ?>">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('admin.worlds.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 <?php echo e(request()->routeIs('admin.worlds.*') ? 'bg-gray-700' : ''); ?>">
                    <span>🌏</span>
                    <span>Dunia</span>
                </a>
                <a href="<?php echo e(route('admin.levels.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 <?php echo e(request()->routeIs('admin.levels.*') ? 'bg-gray-700' : ''); ?>">
                    <span>📚</span>
                    <span>Level</span>
                </a>
                <a href="<?php echo e(route('admin.questions.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 <?php echo e(request()->routeIs('admin.questions.*') ? 'bg-gray-700' : ''); ?>">
                    <span>❓</span>
                    <span>Pertanyaan</span>
                </a>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 <?php echo e(request()->routeIs('admin.users.*') ? 'bg-gray-700' : ''); ?>">
                    <span>👥</span>
                    <span>Users</span>
                </a>

                <hr class="border-gray-700 my-4">

                <a href="<?php echo e(route('game.dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700">
                    <span>🎮</span>
                    <span>Kembali ke Game</span>
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center font-bold">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-sm"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-gray-400 text-xs">Administrator</p>
                    </div>
                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-3">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full btn btn-secondary btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm px-8 py-4">
                <h2 class="text-2xl font-bold text-gray-800"><?php echo $__env->yieldContent('header', 'Dashboard'); ?></h2>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-8">
                <!-- Flash Messages -->
                <?php if(session('success')): ?>
                <div class="alert alert-success mb-6">
                    ✅ <?php echo e(session('success')); ?>

                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="alert alert-error mb-6">
                    ❌ <?php echo e(session('error')); ?>

                </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/layouts/admin.blade.php ENDPATH**/ ?>