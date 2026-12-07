 <?php 
 $__env->startSection('title','Tentang Kami'); ?> 
 
 <?php $__env->startSection('content'); 
 ?>
 <div class="container py-5"><h1>
    <?php echo e($profile->name??'Toko Perabot 2 Putri'); ?>
</h1>
<h4><?php echo e($profile->tagline); ?></h4>
    <p class="mt-4"><?php echo e($profile->description??'Profil toko belum diisi.'); ?></p><p>
        <b>Alamat:</b> <?php echo e($profile->address); ?></p><p>
        <b>Telepon:</b> <?php echo e($profile->phone); ?></p><p>
        <b>Email:</b> <?php echo e($profile->email); ?></p>
    </div><?php $__env->stopSection(); ?>

<?php echo $__env->make
('public.layout', array_diff_key(get_defined_vars(), 
['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/about.blade.php ENDPATH**/ ?>