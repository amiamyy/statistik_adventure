<?php $__env->startSection('header', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!-- Stats Cards -->
<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Users</p>
                    <p class="text-3xl font-bold text-primary-600"><?php echo e($stats['total_users']); ?></p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Worlds</p>
                    <p class="text-3xl font-bold text-blue-600"><?php echo e($stats['total_worlds']); ?></p>
                </div>
                <div class="text-4xl">🌍</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Levels</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo e($stats['total_levels']); ?></p>
                </div>
                <div class="text-4xl">📚</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Questions</p>
                    <p class="text-3xl font-bold text-purple-600"><?php echo e($stats['total_questions']); ?></p>
                </div>
                <div class="text-4xl">❓</div>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Top Players -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-6">Top 5 Players</h2>
                <div class="space-y-3">
                    <?php $__currentLoopData = $topPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                            <?php echo e($index + 1); ?>

                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800"><?php echo e($player->name); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($player->email); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-primary-600"><?php echo e(number_format($player->total_xp)); ?> XP</p>
                            <p class="text-sm text-gray-600"><?php echo e(number_format($player->total_score)); ?> Score</p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- World Stats -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-6">World Completion Stats</h2>
                <div class="space-y-4">
                    <?php $__currentLoopData = $worlds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $world): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold text-gray-800"><?php echo e($world->icon); ?> <?php echo e($world->name); ?></span>
                            <span class="text-sm text-gray-600">
                                <?php echo e($world->completed_count); ?> / <?php echo e($world->levels_count * $stats['total_users']); ?>

                            </span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"
                                 style="width: <?php echo e($world->levels_count > 0 ? ($world->completed_count / ($world->levels_count * max($stats['total_users'], 1))) * 100 : 0); ?>%">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="<?php echo e(route('admin.worlds.create')); ?>" class="block p-3 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🌍</span>
                            <span class="font-semibold text-primary-700">Tambah Dunia</span>
                        </div>
                    </a>
                    <a href="<?php echo e(route('admin.levels.create')); ?>" class="block p-3 bg-green-50 hover:bg-green-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">📚</span>
                            <span class="font-semibold text-green-700">Tambah Level</span>
                        </div>
                    </a>
                    <a href="<?php echo e(route('admin.questions.create')); ?>" class="block p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">❓</span>
                            <span class="font-semibold text-purple-700">Tambah Pertanyaan</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-4">System Info</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600">Laravel Version</p>
                        <p class="font-semibold"><?php echo e(app()->version()); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">PHP Version</p>
                        <p class="font-semibold"><?php echo e(phpversion()); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Total Completions</p>
                        <p class="font-semibold"><?php echo e(number_format($stats['total_completions'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>