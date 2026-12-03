

<?php $__env->startSection('title', '403 - Akses Ditolak'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="kotak text-center">
                <h1 class="display-1 fw-bold text-danger">403</h1>
                <h2 class="h4 mb-3">Akses Ditolak</h2>
                <p class="text-muted">
                    <?php echo e($exception->getMessage() ?: 'Anda tidak memiliki hak akses.'); ?>

                </p>
                <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">Kembali</a>
                <a href="<?php echo e(route('home')); ?>" class="btn btn-primary">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGASBESAR_M2_NAURA\ModulEkspedisiKirim-laravel\resources\views/errors/403.blade.php ENDPATH**/ ?>