<?php 
$__env->startSection('title','Beranda - Toko Perabot 2 Putri'); 
?> 
<?php $__env->startSection('content'); ?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="text-uppercase fw-bold">Solusi kebutuhan rumah</span>
                <h1 class="display-4 fw-bold mt-2">
                    <?php echo e($profile->name??'Toko Perabot 2 Putri'); ?></h1>
                    <p class="lead">
                        <?php echo e($profile->tagline??'Lengkapi kebutuhan rumah Anda dengan mudah.'); ?></p>
                        <a class="btn btn-success btn-lg" href="
                        <?php echo e(route('products')); ?>">Lihat Katalog Produk</a>
                    </div>
                    <div class="col-lg-5 text-center">
                        <div class="display-1">🏡</div>
                        <p>Perlengkapan rumah tangga pilihan</p>
                    </div>
                </div>
            </div>
        </section>
<div class="container py-5">
    <div class="d-flex justify-content-between"><h2>Produk Pilihan</h2>
    <a href="<?php echo e(route('products')); ?>">Lihat semua</a>
</div>
<div class="row g-4 mt-1"><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); 
foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); 
$loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div class="col-6 col-md-3">
    <div class="card h-100"><?php if($p->image): ?>
        <img class="card-img-top product" src="<?php echo e(asset('storage/'.$p->image)); ?>">
        <?php else: ?>
            <div class="product bg-light d-flex align-items-center justify-content-center display-3">🧺</div><?php endif; ?>
            <div class="card-body"><small class="text-muted"><?php echo e($p->category); ?></small>
            <h5><?php echo e($p->name); ?></h5>
            <b>Rp <?php echo e(number_format($p->price,0,',','.')); ?></b>
            <div>
                <a href="<?php echo e(route('products.show',$p)); ?>" class="btn btn-sm btn-outline-success mt-2">Detail</a>
            </div>
        </div>
    </div>
</div><?php endforeach; $__env->popLoop(); 
$loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>Produk akan segera ditambahkan.</p><?php endif; ?>
</div>
    <h2 class="mt-5">Tentang Toko</h2>
    <p><?php echo e(\Illuminate\Support\Str::limit($profile->description??'Toko perlengkapan rumah tangga.',300)); ?></p>
    <a href="<?php echo e(route('about')); ?>">Selengkapnya</a>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/home.blade.php ENDPATH**/ ?>