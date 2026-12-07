 
<?php $__env->startSection('title','Form Produk'); ?> 
<?php $__env->startSection('content'); ?>

<div class="card p-4">
    <h2><?php echo e($item->exists?'Edit':'Tambah'); ?> Produk</h2>
    <form method="POST" action="<?php echo e($action); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php if($method==='PUT'): ?><?php echo method_field('PUT'); ?><?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Nama produk</label>
            <input class="form-control" name="name" value="<?php echo e(old('name',$item->name)); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="category" required>
                <?php $__currentLoopData = ['Peralatan Kebersihan','Peralatan Dapur','Elektronik Rumah Tangga','Perabot Rumah','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option <?php if(old('category',$item->category)===$cat): echo 'selected'; endif; ?>><?php echo e($cat); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" min="0" class="form-control" name="price" value="<?php echo e(old('price',$item->price)); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" min="0" class="form-control" name="stock" value="<?php echo e(old('stock',$item->stock??0)); ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" rows="4" name="description"><?php echo e(old('description',$item->description)); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto produk</label>
            <input type="file" class="form-control" name="image" accept="image/*">
            <?php if($item->image): ?>
                <img class="mt-2" src="<?php echo e(asset('storage/'.$item->image)); ?>" width="100">
            <?php endif; ?>
        </div>
        <button class("btn btn-success">Simpan</button> 
        <a class("btn btn-secondary") href="<?php echo e(route('admin.products.index')); ?>">Kembali</a>
    </form>
</div><?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/products/form.blade.php ENDPATH**/ ?>