<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? config('app.name', 'Transportasi RSAzra')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="<?php if($hideHeader ?? false): ?> overflow-hidden bg-white <?php else: ?> bg-white text-slate-800 antialiased <?php endif; ?>" style="<?php if($hideHeader ?? false): ?> height:100vh; <?php else: ?> min-height:100vh; <?php endif; ?>">
    <div class="<?php if($hideHeader ?? false): ?> d-flex <?php else: ?> d-flex flex-column <?php endif; ?>" style="<?php if($hideHeader ?? false): ?> height:100vh; <?php else: ?> min-height:100vh; <?php endif; ?>">

        <?php if (! ($hideHeader ?? false)): ?>
            <header class="shadow-lg" style="background-color:#059669;">
                <div class="container-xl px-4 py-3 d-flex align-items-center justify-content-between" style="max-width:72rem;">
                    <div class="min-w-0">
                        <div class="text-xxs text-uppercase tracking-widest fw-600" style="color:rgba(209,250,229,0.8);">
                            RS Azra
                        </div>
                    </div>
                </div>
            </header>
        <?php endif; ?>

        <div class="<?php if($hideHeader ?? false): ?> flex-grow-1 d-flex w-100 <?php else: ?> flex-grow-1 d-flex align-items-center justify-content-center px-3 px-sm-4 py-5 <?php endif; ?>">
            <?php if($hideHeader ?? false): ?>
                <?php echo e($slot); ?>

            <?php else: ?>
                <div class="w-100" style="max-width:28rem;">
                    <div class="mb-4 text-center">
                        
                    </div>

                    <div class="bg-white shadow-xl border border-slate-200 rounded p-4 p-sm-4 transition">
                        <?php echo e($slot); ?>

                    </div>

                    <div class="mt-4 text-center text-xs text-slate-400">
                        <?php echo e(config('app.name', 'Laravel')); ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\layouts\login.blade.php ENDPATH**/ ?>