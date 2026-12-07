 <?php $__env->startSection('title',$product->name); ?> <?php $__env->startSection('content'); ?>
 <div class="container py-5">
    <div class="row g-4">
        <div class="col-md-5"><?php if($product->image): ?>
            <img class="img-fluid rounded" src="<?php echo e(asset('storage/'.$product->image)); ?>"><?php else: ?>
                <div class="display-1">🛒</div><?php endif; ?>
            </div>
            <div class="col-md-7">
                <small><?php echo e($product->category); ?></small>
                <h1><?php echo e($product->name); ?></h1>
                <h3>Rp <?php echo e(number_format($product->price,0,',','.')); ?></h3>
                <p><?php echo e($product->description); ?></p>
                <p>Stok tersedia: <?php echo e($product->stock); ?></p>
                <a href="<?php echo e(route('products')); ?>" class="btn btn-outline-success">Kembali ke katalog</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/product.blade.php ENDPATH**/ ?>