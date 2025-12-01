<?php $__env->startSection('content'); ?>

    <div class="row">

        <!-- Welcome Card -->
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-1">Selamat Datang 👋</h3>
                    <p class="text-muted">
                        Ini adalah dashboard sederhana untuk mengelola produk.
                    </p>
                </div>
            </div>
        </div>

        <!-- Summary Box -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Total Produk</h5>
                    <h2 class="text-primary"><?php echo e($productCount); ?></h2>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Tambah Produk</h5>
                    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-success mt-2">+ Input Produk Baru</a>
                </div>
            </div>
        </div>

        <!-- View Product -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>Kelola Produk</h5>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary mt-2">Lihat Semua Produk</a>
                </div>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\product-management\product-management\resources\views/welcome.blade.php ENDPATH**/ ?>