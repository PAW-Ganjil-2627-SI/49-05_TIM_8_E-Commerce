<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Modul Ekspedisi Kirim</h1>
        <p class="text-muted mb-3">Sistem E-Commerce Toko Online UMKM Lokal</p>
        <p class="mb-4">
            Modul ini mengelola data master kurir atau ekspedisi pengiriman, jenis layanan
            (Reguler dan Express), serta zona pengiriman beserta estimasi waktu dan biayanya.
        </p>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Ekspedisi::class)): ?>
            <a href="#form-ekspedisi" class="btn btn-primary px-4 py-2">Tambah Ekspedisi</a>
        <?php endif; ?>
        <a href="<?php echo e(route('ekspedisi.daftar')); ?>" class="btn btn-outline-primary px-4 py-2">Lihat Daftar</a>
    </div>
</section>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Ekspedisi::class)): ?>
    <?php echo $__env->make('ekspedisi.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php else: ?>
    <div class="container">
        <div class="alert alert-info mt-4">
            Hanya admin dan staf yang dapat menambah data ekspedisi.
            <?php if(auth()->guard()->guest()): ?>
                Silakan <a href="<?php echo e(route('login')); ?>">login</a> terlebih dahulu.
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\tugas PAW\49-05_TIM_8_E-Commerce\ModulEkspedisiKirim-laravel\resources\views/ekspedisi/index.blade.php ENDPATH**/ ?>