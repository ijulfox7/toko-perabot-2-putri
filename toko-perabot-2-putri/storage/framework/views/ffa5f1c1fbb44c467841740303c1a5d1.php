 <?php $__env->startSection('title',$heading); ?> <?php $__env->startSection('content'); ?>
<div class="card p-4">
    <h2><?php echo e($item->exists?'Edit':'Tambah'); ?> <?php echo e($heading); ?></h2>
    <form method="POST" action="<?php echo e($action); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php if($method==='PUT'): ?><?php echo method_field('PUT'); ?><?php endif; ?>
<div class="mb-3">
    <label class="form-label">Judul</label>
    <input name="title" class="form-control" value="<?php echo e(old('title',$item->title)); ?>" required>
</div>
<?php if($type==='article'): ?>
    <div class="mb-3">
            <label class="form-label">Isi artikel</label>
        <textarea name="content" rows="8" class="form-control" required><?php echo e(old('content',$item->content)); ?>
    </textarea>
    </div>
<div class="mb-3">
    <label class="form-label">Tanggal publikasi</label>
    <input type="date" name="published_at" class="form-control" value="<?php echo e(old('published_at',$item->published_at?->format('Y-m-d'))); ?>">
</div>
<?php else: ?>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control"><?php echo e(old('description',$item->description)); ?></textarea>
    </div>
<?php endif; ?>
<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="image" class="form-control" accept="image/*" <?php if($type==='gallery'&&!$item->exists): ?> required <?php endif; ?>>
    <?php if($item->image): ?>
        <img class="mt-2" src="<?php echo e(asset('storage/'.$item->image)); ?>" width="100">
    <?php endif; ?>
</div>
<button class="btn btn-success">Simpan</button>
<a class="btn btn-secondary" href="<?php echo e(url()->previous()); ?>">Kembali</a>
</form>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/content/form.blade.php ENDPATH**/ ?>