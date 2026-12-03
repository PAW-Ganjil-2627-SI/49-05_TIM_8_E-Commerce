<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Modul Ekspedisi Kirim'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">Modul Ekspedisi Kirim</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->is('/')]); ?>" href="<?php echo e(url('/')); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->is('daftar-ekspedisi')]); ?>" href="<?php echo e(url('/daftar-ekspedisi')); ?>">Daftar Ekspedisi</a>
                    </li>
                    <li class="nav-item">
                        <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->is('wilayah-pengiriman')]); ?>" href="<?php echo e(route('wilayah.index')); ?>">Wilayah</a>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lihat-rekap')): ?>
                            <li class="nav-item">
                                <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->is('rekap-ekspedisi')]); ?>" href="<?php echo e(route('ekspedisi.rekap')); ?>">Rekap</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <form action="<?php echo e(route('logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="nav-link btn btn-link">
                                    Logout (<?php echo e(Auth::user()->username); ?> - <?php echo e(Auth::user()->role); ?>)
                                </button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'active' => request()->is('login')]); ?>" href="<?php echo e(route('login')); ?>">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
                </ul>
            </div>
        </div>
    </nav>

    <?php if(session('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success mb-0"><?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\DELL\Documents\tugas PAW\49-05_TIM_8_E-Commerce\ModulEkspedisiKirim-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>