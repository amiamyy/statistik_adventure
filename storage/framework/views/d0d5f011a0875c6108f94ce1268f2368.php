<?php $__env->startSection('header', 'Kelola Level'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">Daftar Level</h2>
    <a href="<?php echo e(route('admin.levels.create')); ?>" class="btn btn-primary">
        + Tambah Level
    </a>
</div>

<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">World</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Difficulty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pertanyaan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($level->order); ?></td>
                        <td class="px-6 py-4 text-sm">
                            <div class="font-medium"><?php echo e($level->title); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e(Str::limit($level->description, 50)); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($level->world->name); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 py-1 rounded text-xs
                                <?php if($level->difficulty == 'easy'): ?> bg-green-100 text-green-800
                                <?php elseif($level->difficulty == 'medium'): ?> bg-yellow-100 text-yellow-800
                                <?php else: ?> bg-red-100 text-red-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($level->difficulty)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($level->max_score); ?> / <?php echo e($level->max_xp); ?> XP</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($level->questions_count); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form action="<?php echo e(route('admin.levels.toggle-active', $level)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="px-2 py-1 rounded text-xs
                                    <?php echo e($level->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'); ?>">
                                    <?php echo e($level->is_active ? 'Active' : 'Inactive'); ?>

                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex gap-2">
                                <a href="<?php echo e(route('admin.levels.edit', $level)); ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="<?php echo e(route('admin.levels.destroy', $level)); ?>" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus level ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            Belum ada level. <a href="<?php echo e(route('admin.levels.create')); ?>" class="text-blue-600">Tambah level baru</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\MAGANG\statistik_adventure\statistik_adventure-main\resources\views/admin/levels/index.blade.php ENDPATH**/ ?>