 <?php $__env->startSection('title','Artikel'); ?> <?php $__env->startSection('content'); ?>
 <div class="container py-5">
    <h1>Artikel & Informasi</h1>
    <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="border-bottom py-4">
        <h3><?php echo e($a->title); ?></h3>
        <small><?php echo e($a->published_at?->format('d-m-Y')); ?>
    </small><p class="mt-2"><?php echo e(\Illuminate\Support\Str::limit(strip_tags($a->content),400)); ?></p>
</article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada artikel.</p>
    <?php endif; ?><?php echo e($articles->links()); ?>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/articles.blade.php ENDPATH**/ ?>