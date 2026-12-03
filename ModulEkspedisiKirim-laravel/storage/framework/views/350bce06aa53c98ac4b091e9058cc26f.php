<?php $__env->startSection('title', 'Wilayah Pengiriman'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <h1 class="h3 fw-bold mb-1">Wilayah Jangkauan Pengiriman</h1>
    <p class="text-muted">Data provinsi diambil dari API publik Wilayah Indonesia.</p>

    <p>Jumlah provinsi: <strong><?php echo e($jumlah); ?></strong></p>

    <div class="table-responsive bg-white p-3 border rounded-1">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Provinsi</th>
                    <th>Nama Provinsi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $daftarProvinsi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($item['id']); ?></td>
                        <td><?php echo e($item['name']); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($jumlah == 0): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Data wilayah tidak dapat dimuat saat ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\tugas PAW\49-05_TIM_8_E-Commerce\ModulEkspedisiKirim-laravel\resources\views/wilayah/index.blade.php ENDPATH**/ ?>