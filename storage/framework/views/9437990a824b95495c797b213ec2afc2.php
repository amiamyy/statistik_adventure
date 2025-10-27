<?php $__env->startSection('title', 'Peta Dunia - Statistik Adventure'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Pilih Petualangan Anda 🗺️</h1>
        <p class="text-xl text-gray-600">Jelajahi 3 dunia statistik yang menakjubkan</p>
    </div>

    <!-- Worlds Grid -->
    <div class="grid md:grid-cols-3 gap-8 mb-12">
        <?php $__currentLoopData = $worlds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $world): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="world-card <?php echo e($world->is_unlocked ? '' : 'locked'); ?>"
             onclick="<?php echo e($world->is_unlocked ? "window.location.href='" . route('game.worlds.show', $world->slug) . "'" : ''); ?>">
            <div class="p-8">
                <!-- Icon -->
                <div class="text-7xl mb-6 text-center"><?php echo e($world->icon); ?></div>

                <!-- Title -->
                <h2 class="text-3xl font-bold mb-4 text-center"><?php echo e($world->name); ?></h2>

                <!-- Description -->
                <p class="text-white/90 mb-6 text-center"><?php echo e($world->description); ?></p>

                <?php if($world->is_unlocked): ?>
                    <!-- Progress -->
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span>Progress</span>
                            <span class="font-bold"><?php echo e($world->progress_percentage); ?>%</span>
                        </div>
                        <div class="w-full bg-white/30 rounded-full h-3">
                            <div class="bg-white rounded-full h-3 transition-all duration-500"
                                 style="width: <?php echo e($world->progress_percentage); ?>%"></div>
                        </div>
                    </div>

                    <!-- Levels Info -->
                    <div class="text-center">
                        <p class="text-sm mb-4"><?php echo e($world->levels->count()); ?> Level Tersedia</p>
                        <button class="btn bg-white text-primary-600 hover:bg-gray-100 w-full">
                            Mulai Petualangan 🚀
                        </button>
                    </div>
                <?php else: ?>
                    <!-- Locked State -->
                    <div class="text-center">
                        <div class="text-5xl mb-4">🔒</div>
                        <p class="font-semibold mb-2">Terkunci</p>
                        <p class="text-sm text-white/80">Butuh <?php echo e($world->min_xp_required); ?> XP</p>
                        <p class="text-xs text-white/70 mt-2">XP kamu: <?php echo e($user->total_xp); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Decoration -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-12 -mb-12"></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- User Stats -->
    <div class="card">
        <div class="card-body">
            <div class="grid md:grid-cols-4 gap-6 text-center">
                <div>
                    <p class="text-4xl font-bold text-primary-600"><?php echo e($user->total_xp); ?></p>
                    <p class="text-gray-600 mt-2">Total XP</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-yellow-600"><?php echo e($user->total_score); ?></p>
                    <p class="text-gray-600 mt-2">Total Score</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-green-600"><?php echo e($user->progresses()->where('completed', true)->count()); ?></p>
                    <p class="text-gray-600 mt-2">Level Selesai</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-purple-600"><?php echo e($user->badges()->count()); ?></p>
                    <p class="text-gray-600 mt-2">Badges</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/game/world-map.blade.php ENDPATH**/ ?>