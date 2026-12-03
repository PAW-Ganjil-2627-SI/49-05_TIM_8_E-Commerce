<?php $__env->startSection('title', 'Edit Ekspedisi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="kotak">
                <h2 class="h4 fw-bold judul border-bottom pb-2">Edit Data Ekspedisi</h2>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('ubahTarif', $ekspedisi)): ?>
                    <div class="alert alert-info">
                        Sebagai staf, Anda tidak dapat mengubah Kode dan Biaya Kirim.
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('ekspedisi.update', $ekspedisi)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Ekspedisi</label>
                            <input type="text" class="form-control" name="kode"
                                value="<?php echo e(old('kode', $ekspedisi->kode)); ?>" required
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('ubahTarif', $ekspedisi)): ?> readonly <?php endif; ?>>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Ekspedisi</label>
                            <input type="text" class="form-control" name="nama"
                                value="<?php echo e(old('nama', $ekspedisi->nama)); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Layanan</label>
                            <select class="form-select" name="layanan" required>
                                <?php $__currentLoopData = ['Reguler', 'Express']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pilihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($pilihan); ?>" <?php if($ekspedisi->layanan == $pilihan): echo 'selected'; endif; ?>><?php echo e($pilihan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Zona Pengiriman</label>
                            <select class="form-select" name="zona" required>
                                <?php $__currentLoopData = ['Zona 1', 'Zona 2', 'Zona 3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pilihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($pilihan); ?>" <?php if($ekspedisi->zona == $pilihan): echo 'selected'; endif; ?>><?php echo e($pilihan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Estimasi Pengiriman (hari)</label>
                            <input type="number" class="form-control" name="estimasi" min="1"
                                value="<?php echo e(old('estimasi', $ekspedisi->estimasi)); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Biaya Kirim (Rp)</label>
                            <input type="number" class="form-control" name="biaya" min="0"
                                value="<?php echo e(old('biaya', $ekspedisi->biaya)); ?>" required
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('ubahTarif', $ekspedisi)): ?> readonly <?php endif; ?>>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="status" required>
                            <?php $__currentLoopData = ['Aktif', 'Nonaktif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pilihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($pilihan); ?>" <?php if($ekspedisi->status == $pilihan): echo 'selected'; endif; ?>><?php echo e($pilihan); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo e(route('ekspedisi.daftar')); ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\TUGASBESAR_M2_NAURA\ModulEkspedisiKirim-laravel\resources\views/ekspedisi/edit.blade.php ENDPATH**/ ?>