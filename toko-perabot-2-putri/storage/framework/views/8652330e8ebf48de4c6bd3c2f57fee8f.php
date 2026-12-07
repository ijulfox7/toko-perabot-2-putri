<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Toko Perabot 2 Putri'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            min-height: 100vh; margin: 0; display: flex; flex-direction: column;
            color: #25352d;
        }
        .navbar { background: #25352d; }
        .navbar a { color: white !important; }
        .site-main { flex: 1 0 auto; width: 100%; }
        .hero { background: #eaf1eb; padding: 75px 0; }
        .product { height: 180px; object-fit: cover; }
        .footer { flex-shrink: 0; margin-top: auto; background: #25352d; color: white; padding: 28px 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">Toko Perabot 2 Putri</a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="nav" class="collapse navbar-collapse">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a>
                    <a class="nav-link" href="<?php echo e(route('products')); ?>">Produk</a>
                    <a class="nav-link" href="<?php echo e(route('articles')); ?>">Artikel</a>
                    <a class="nav-link" href="<?php echo e(route('about')); ?>">Tentang Kami</a>
                    <a class="nav-link" href="<?php echo e(route('login')); ?>">Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="site-main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer">
        <div class="container">© <?php echo e(date('Y')); ?> Toko Perabot 2 Putri · Perlengkapan rumah tangga untuk keluarga.</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/public/layout.blade.php ENDPATH**/ ?>