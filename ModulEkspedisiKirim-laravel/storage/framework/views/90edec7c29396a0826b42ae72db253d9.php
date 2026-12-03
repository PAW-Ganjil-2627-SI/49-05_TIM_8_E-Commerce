<?php $__env->startSection('title', 'Rekap Ekspedisi'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <h1 class="h3 fw-bold mb-4">Rekap Ekspedisi Kirim</h1>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="kotak text-center my-0">
                <div class="text-muted">Total Ekspedisi</div>
                <div class="display-6 fw-bold"><?php echo e($total); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak text-center my-0">
                <div class="text-muted">Aktif</div>
                <div class="display-6 fw-bold text-success"><?php echo e($aktif); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak text-center my-0">
                <div class="text-muted">Nonaktif</div>
                <div class="display-6 fw-bold text-danger"><?php echo e($nonaktif); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak text-center my-0">
                <div class="text-muted">Rata-rata Biaya</div>
                <div class="h3 fw-bold">Rp <?php echo e(number_format($rataBiaya, 0, ',', '.')); ?></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="kotak text-center my-0">
                <div class="text-muted">Layanan Reguler</div>
                <div class="display-6 fw-bold"><?php echo e($reguler); ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="kotak text-center my-0">
                <div class="text-muted">Layanan Express</div>
                <div class="display-6 fw-bold"><?php echo e($express); ?></div>
            </div>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGASBESAR_M2_NAURA\ModulEkspedisiKirim-laravel\resources\views/ekspedisi/rekap.blade.php ENDPATH**/ ?>