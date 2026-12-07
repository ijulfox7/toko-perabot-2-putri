<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?> - Admin Toko Perabot 2 Putri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f5f6f8; }
        .admin-shell { min-height: 100vh; }
        .sidebar {
            width: 245px; position: fixed; inset: 0 auto 0 0;
            background: #25352d; color: #fff; padding: 24px 16px;
            overflow-y: auto; z-index: 10;
        }
        .sidebar a {
            display: block; color: #e9f0eb; text-decoration: none;
            padding: 11px 12px; border-radius: 8px; margin-bottom: 4px;
        }
        .sidebar a:hover { background: #405548; }
        .main {
            margin-left: 245px; min-height: 100vh;
            padding: 32px; width: calc(100% - 245px);
        }
        .dashboard-stats {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px; width: 100%; align-items: stretch;
        }
        .dashboard-stats .card { width: 100%; min-width: 0; height: 100%; }
        .dashboard-stats .card-body { padding: 24px; }
        .dashboard-stats .stat-number { font-size: clamp(2rem, 4vw, 2.8rem); line-height: 1.15; }
        .card { border: 0; box-shadow: 0 3px 16px #1d2b2010; }
        @media (max-width: 900px) {
            .dashboard-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin: 0; padding: 20px 16px; width: 100%; min-height: auto; }
            .dashboard-stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <h5 class="mb-4">Toko Perabot 2 Putri</h5>
        <nav>
            <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('admin.products.index')); ?>">Kelola Produk</a>
            <a href="<?php echo e(route('admin.articles.index')); ?>">Kelola Artikel</a>
            <a href="<?php echo e(route('admin.galleries.index')); ?>">Galeri</a>
            <a href="<?php echo e(route('admin.profile.edit')); ?>">Profil Toko</a>
            <a href="<?php echo e(route('home')); ?>" target="_blank">Lihat Website ↗</a>
        </nav>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-4">
            <?php echo csrf_field(); ?>
            <button class="btn btn-outline-light w-100">Logout</button>
        </form>
    </aside>

    <main class="main">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
</body>
</html>
<?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/template.blade.php ENDPATH**/ ?>