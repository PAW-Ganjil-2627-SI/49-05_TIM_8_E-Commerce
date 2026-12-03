<?php $__env->startSection('title', 'Daftar Ekspedisi'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Daftar Ekspedisi Kirim</h1>
        <p class="text-muted">Data kurir, jenis layanan, dan zona pengiriman yang tersedia.</p>
    </div>

    <div class="table-responsive bg-white p-3 border rounded-1">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Ekspedisi</th>
                    <th scope="col">Layanan</th>
                    <th scope="col">Zona</th>
                    <th scope="col">Estimasi (hari)</th>
                    <th scope="col">Biaya Kirim</th>
                    <th scope="col" class="text-center">Status</th>
                    <?php if(auth()->guard()->check()): ?>
                        <th scope="col" class="text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $ekspedisi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($item->kode); ?></td>
                        <td><?php echo e($item->nama); ?></td>
                        <td><?php echo e($item->layanan); ?></td>
                        <td><?php echo e($item->zona); ?></td>
                        <td><?php echo e($item->estimasi); ?></td>
                        <td>Rp <?php echo e(number_format($item->biaya, 0, ',', '.')); ?></td>
                        <td class="text-center">
                            <?php if($item->status == 'Aktif'): ?>
                                <span class="badge bg-success px-2 py-1">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger px-2 py-1">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <?php if(auth()->guard()->check()): ?>
                            <td class="text-center">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $item)): ?>
                                    <a href="<?php echo e(route('ekspedisi.edit', $item)); ?>"
                                        class="btn btn-sm btn-warning me-1">Edit</a>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $item)): ?>
                                    <form action="<?php echo e(route('ekspedisi.destroy', $item)); ?>" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($ekspedisi->isEmpty()): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data ekspedisi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\tugas PAW\49-05_TIM_8_E-Commerce\ModulEkspedisiKirim-laravel\resources\views/ekspedisi/daftar.blade.php ENDPATH**/ ?>