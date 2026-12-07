 
<?php $__env->startSection('title',$heading); ?> 
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Kelola <?php echo e($heading); ?></h2>
    <a class="btn btn-success" href="<?php echo e($create); ?>">+ Tambah <?php echo e($heading); ?></a>
</div>
<div class="card p-3 table-responsive">
    <table class="table">
<thead>
        <tr><th>No</th>
        <th><?php echo e($field); ?></th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr>
    <td><?php echo e($loop->iteration); ?></td>
    <td><?php echo e($item->$field); ?></td>
    <td><?php if($item->image): ?>
        <img src="<?php echo e(asset('storage/'.$item->image)); ?>" width="70"><?php endif; ?></td>
        <td>
            <a class="btn btn-sm btn-warning" href="<?php echo e(route($editRoute,$item)); ?>">Edit</a> 
        <form class="d-inline" method="POST" action="<?php echo e(route($deleteRoute,$item)); ?>" onsubmit="return confirm('Hapus data?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
    </td>
</tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
    <td colspan="4" class="text-center">Belum ada data.</td>
</tr><?php endif; ?></tbody>
</table>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/content/index.blade.php ENDPATH**/ ?>