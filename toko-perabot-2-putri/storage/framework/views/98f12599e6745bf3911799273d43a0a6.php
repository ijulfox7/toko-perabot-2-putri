 <?php $__env->startSection('title','Profil Toko'); ?> <?php $__env->startSection('content'); ?>
<div class="card p-4">
    <h2>Profil Perusahaan</h2>
    <form method="POST" action="<?php echo e(route('admin.profile.update')); ?>" 
    enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<?php $__currentLoopData = [
'name'=>'Nama toko',
'tagline'=>'Slogan',
'phone'=>'Nomor telepon',
'email'=>'Email']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="mb-3">
    <label class="form-label"><?php echo e($label); ?></label>
    <input class="form-control" name="<?php echo e($key); ?>" value="<?php echo e(old($key,$profile->$key)); ?>" <?php if($key==='name'): ?>required <?php endif; ?>>
</div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="description" rows="5" required><?php echo e(old('description',$profile->description)); ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea class="form-control" name="address"><?php echo e(old('address',$profile->address)); ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Logo toko</label>
    <input type="file" class="form-control" name="logo" accept="image/*">
    <?php if($profile->logo): ?>
        <img src="<?php echo e(asset('storage/'.$profile->logo)); ?>" width="100" class="mt-2">
    <?php endif; ?>
</div>
<button class="btn btn-success">Simpan Profil</button>
</form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\toko-perabot-2-putri\toko-perabot-2-putri\resources\views/admin/profile.blade.php ENDPATH**/ ?>