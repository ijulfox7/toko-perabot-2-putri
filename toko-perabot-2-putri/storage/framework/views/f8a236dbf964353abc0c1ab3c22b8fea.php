 <?php $__env->startSection('title','Katalog Produk'); ?> <?php $__env->startSection('content'); ?>
 <div class="container py-5">
    <h1>Katalog Produk</h1>
    <p>Temukan perlengkapan rumah tangga yang kamu butuhkan.</p>
        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); 
            foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = 
            false; ?>
        <div class="col-6 col-md-3">
            <div class="card h-100"><?php if($p->image): ?>
                <img class="card-img-top product" src="
                <?php echo e(asset('storage/'.$p->image)); ?>">
                <?php else: ?>
                    <div class="product bg-light d-flex align-items-center 
                    justify-content-center display-3">🧹</div><?php endif; ?>
                    <div class="card-body">
                        <small><?php echo e($p->category); ?></small>
                        <h5><?php echo e($p->name); ?></h5>
                        <b>Rp <?php echo e(number_format($p->price,0,',','.')); ?></b>
                        <p><a href="<?php echo e(route('products.show',$p)); ?>">Lihat detail</a>
                    </p>
                </div>
            </div>
        </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Belum ada produk.</p><?php endif; ?>
        </div><?php echo e($products->links()); ?>
    </div>
        <?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/products.blade.php ENDPATH**/ ?>