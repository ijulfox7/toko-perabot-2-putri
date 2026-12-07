 <?php $__env->startSection('title','Produk'); ?> <?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h2>Data Produk</h2><div><a class="btn btn-danger" href="<?php echo e(route('admin.products.pdf')); ?>">Cetak PDF</a> <a class="btn btn-success" href="<?php echo e(route('admin.products.create')); ?>">+ Tambah Produk</a></div></div>
<div class="card p-3 table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
                <td><?php if($i->image): ?>
                    <img src="<?php echo e(asset('storage/'.$i->image)); ?>" width="65"><?php endif; ?></td>
                    <td><?php echo e($i->name); ?></td>
                    <td><?php echo e($i->category); ?></td>
                    <td>Rp <?php echo e(number_format($i->price,0,',','.')); ?></td>
                    <td><?php echo e($i->stock); ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="<?php echo e(route('admin.products.edit',$i)); ?>">Edit</a> 
                    <form class="d-inline" method="POST" action="<?php echo e(route('admin.products.destroy',$i)); ?>" onsubmit="return confirm('Hapus produk?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
            </td>
        </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
            <td colspan="7" class="text-center">Belum ada produk.</td>
</tr><?php endif; ?></tbody>
</table>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/products/index.blade.php ENDPATH**/ ?>