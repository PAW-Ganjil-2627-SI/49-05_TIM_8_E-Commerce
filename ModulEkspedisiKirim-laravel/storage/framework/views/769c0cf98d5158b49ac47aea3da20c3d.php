<section id="form-ekspedisi" class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="kotak">
                    <h2 class="h4 fw-bold judul border-bottom pb-2">Formulir Tambah Ekspedisi</h2>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('ekspedisi.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode" class="form-label fw-semibold">Kode Ekspedisi</label>
                                <input type="text" class="form-control" id="kode" name="kode"
                                    value="<?php echo e(old('kode')); ?>" placeholder="Contoh: EXP004" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Ekspedisi</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    value="<?php echo e(old('nama')); ?>" placeholder="Contoh: Anteraja" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="layanan" class="form-label fw-semibold">Jenis Layanan</label>
                                <select class="form-select" id="layanan" name="layanan" required>
                                    <option value="" selected disabled>-- Pilih Layanan --</option>
                                    <?php $__currentLoopData = ['Reguler', 'Express']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pilihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($pilihan); ?>" <?php if(old('layanan') == $pilihan): echo 'selected'; endif; ?>><?php echo e($pilihan); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="zona" class="form-label fw-semibold">Zona Pengiriman</label>
                                <select class="form-select" id="zona" name="zona" required>
                                    <option value="" selected disabled>-- Pilih Zona --</option>
                                    <?php $__currentLoopData = ['Zona 1', 'Zona 2', 'Zona 3']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pilihan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($pilihan); ?>" <?php if(old('zona') == $pilihan): echo 'selected'; endif; ?>><?php echo e($pilihan); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="estimasi" class="form-label fw-semibold">Estimasi Pengiriman (hari)</label>
                                <input type="number" class="form-control" id="estimasi" name="estimasi"
                                    value="<?php echo e(old('estimasi')); ?>" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="biaya" class="form-label fw-semibold">Biaya Kirim (Rp)</label>
                                <input type="number" class="form-control" id="biaya" name="biaya"
                                    value="<?php echo e(old('biaya')); ?>" min="0" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Simpan Ekspedisi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section><?php /**PATH C:\xampp\htdocs\TUGASBESAR_M2_NAURA\ModulEkspedisiKirim-laravel\resources\views/ekspedisi/form.blade.php ENDPATH**/ ?>