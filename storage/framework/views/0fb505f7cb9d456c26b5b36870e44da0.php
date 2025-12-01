

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Produk</h2>
        <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">Tambah Produk</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->sku); ?></td>
                    <td><?php echo e($p->name); ?></td>
                    <td><?php echo e($p->stock); ?></td>
                    <td><?php echo e($p->description); ?></td>
                    <td>
                        <a href="<?php echo e(route('products.edit', $p->sku)); ?>" class="btn btn-warning btn-sm">Edit</a>

                        <form action="<?php echo e(route('products.destroy', $p->sku)); ?>" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>

                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada produk</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\product-management\product-management\resources\views/products/index.blade.php ENDPATH**/ ?>