<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-4">
        <h2 class="mb-1">Dashboard Administrator</h2>
        <p class="text-muted mb-0">Ringkasan pengelolaan Toko Perabot 2 Putri.</p>
    </div>

    <div class="dashboard-stats mb-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Total Produk</div>
                <div class="stat-number fw-bold"><?php echo e($products); ?></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Total Artikel</div>
                <div class="stat-number fw-bold"><?php echo e($articles); ?></div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Foto Galeri</div>
                <div class="stat-number fw-bold"><?php echo e($galleries); ?></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-2">Menu Pengelolaan</h5>
            <p class="text-muted mb-0">
                Gunakan menu di sebelah kiri untuk mengelola produk, artikel, galeri, dan profil toko.
            </p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>