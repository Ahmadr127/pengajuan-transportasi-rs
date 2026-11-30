<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Manajemen Kendaraan — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Kendaraan — SIPETRANS']); ?>
    <div class="container-fluid px-3 pt-4 pb-6">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="fw-bold text-slate-800 mb-0" style="font-size:1.1rem;">Master Kendaraan</h1>
                <p class="text-slate-500 text-xs mt-1 mb-0">Kelola data kendaraan transportasi</p>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vehicle.create')): ?>
            <a href="<?php echo e(route('admin.vehicles.create')); ?>"
               class="btn btn-sp-primary d-inline-flex align-items-center gap-2 text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="fw-600">Tambah</span>
            </a>
            <?php endif; ?>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-sp-success border border-emerald-200 rounded px-3 py-2 mb-3 text-xs fw-500">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Desktop Table -->
        <form method="GET" action="<?php echo e(route('admin.vehicles.index')); ?>" id="vehicles-filter-form">
        <div class="d-none d-lg-block sp-card overflow-hidden mb-3">
            <div class="overflow-x-auto">
                <table class="sp-table w-100 text-xs">
                    <thead>
                        
                        <tr class="bg-slate-50 border-bottom border-slate-200">
                            <th class="py-2 px-3">
                                <input type="text" name="nama" value="<?php echo e(request('nama')); ?>" placeholder="Cari nama..."
                                       class="form-control form-control-sm text-xxs border-slate-300">
                            </th>
                            <th class="py-2 px-3">
                                <select name="type" class="form-select form-select-sm text-xxs border-slate-300">
                                    <option value="">Semua</option>
                                    <option value="umum" <?php if(request('type') === 'umum'): echo 'selected'; endif; ?>>Umum</option>
                                    <option value="ambulance" <?php if(request('type') === 'ambulance'): echo 'selected'; endif; ?>>Ambulance</option>
                                </select>
                            </th>
                            <th class="py-2 px-3">
                                <input type="text" name="plat" value="<?php echo e(request('plat')); ?>" placeholder="Cari plat..."
                                       class="form-control form-control-sm text-xxs border-slate-300">
                            </th>
                            <th class="py-2 px-3">
                                <input type="text" name="merk" value="<?php echo e(request('merk')); ?>" placeholder="Cari merk..."
                                       class="form-control form-control-sm text-xxs border-slate-300">
                            </th>
                            <th class="py-2 px-3"></th>
                            <th class="py-2 px-3">
                                <select name="is_active" class="form-select form-select-sm text-xxs border-slate-300">
                                    <option value="">Semua</option>
                                    <option value="1" <?php if(request('is_active') === '1'): echo 'selected'; endif; ?>>Aktif</option>
                                    <option value="0" <?php if(request('is_active') === '0'): echo 'selected'; endif; ?>>Nonaktif</option>
                                </select>
                            </th>
                            <th class="py-2 px-3"></th>
                        </tr>
                        
                        <tr class="text-start text-xxs fw-600 text-white text-uppercase" style="background: linear-gradient(to right, #007774, #009e9a);">
                            <th class="py-2 px-3">Nama Unit</th>
                            <th class="py-2 px-3">Jenis</th>
                            <th class="py-2 px-3">Plat Nomor</th>
                            <th class="py-2 px-3">Merk/Model</th>
                            <th class="py-2 px-3">KM Terkini</th>
                            <th class="py-2 px-3">Status</th>
                            <th class="py-2 px-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="py-2 px-3">
                                    <div class="fw-600 text-slate-900"><?php echo e($vehicle->name); ?></div>
                                </td>
                                <td class="py-2 px-3">
                                    <?php if($vehicle->type === 'ambulance'): ?>
                                        <span class="badge-red">Ambulance</span>
                                    <?php else: ?>
                                        <span class="badge-blue">Umum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2 px-3 text-slate-700 font-monospace fw-500"><?php echo e($vehicle->plate_number); ?></td>
                                <td class="py-2 px-3 text-slate-700">
                                    <?php echo e($vehicle->brand ?? '-'); ?>

                                    <?php if($vehicle->model): ?><span class="text-slate-500">/ <?php echo e($vehicle->model); ?></span><?php endif; ?>
                                </td>
                                <td class="py-2 px-3">
                                    <?php if($vehicle->last_km !== null): ?>
                                        <span class="fw-600 text-slate-800"><?php echo e(number_format($vehicle->last_km, 0, ',', '.')); ?></span>
                                        <span class="text-slate-400 text-xxs"> km</span>
                                    <?php else: ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2 px-3">
                                    <?php if($vehicle->is_active): ?>
                                        <span class="badge-emerald">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge-slate">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2 px-3 text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vehicle.edit')): ?>
                                        <a href="<?php echo e(route('admin.vehicles.edit', $vehicle)); ?>"
                                            class="btn-action-edit">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vehicle.delete')): ?>
                                        <button type="button" class="btn-action-delete"
                                                onclick="deleteVehicle('<?php echo e(route('admin.vehicles.destroy', $vehicle)); ?>')">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="py-5 text-center text-slate-500 text-xs">Tidak ada data kendaraan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2 bg-slate-50 border-top border-slate-200">
                <?php echo e($vehicles->links()); ?>

            </div>
        </div>
        </form>

        
        <form id="delete-vehicle-form" method="POST" style="display:none;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
        </form>

        <script>
            function deleteVehicle(url) {
                if (!confirm('Yakin ingin menghapus kendaraan ini?')) return;
                const form = document.getElementById('delete-vehicle-form');
                form.action = url;
                form.submit();
            }

            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('vehicles-filter-form');
                if (!form) return;
                let timer;

                function submitClean() {
                    clearTimeout(timer);
                    timer = setTimeout(() => {
                        form.querySelectorAll('input, select').forEach(el => {
                            if (el.value === '') el.disabled = true;
                        });
                        form.submit();
                    }, 400);
                }

                form.querySelectorAll('input[type="text"]').forEach(el => {
                    el.addEventListener('input', submitClean);
                });
                form.querySelectorAll('select').forEach(el => {
                    el.addEventListener('change', () => {
                        clearTimeout(timer);
                        form.querySelectorAll('input, select').forEach(e => {
                            if (e.value === '') e.disabled = true;
                        });
                        form.submit();
                    });
                });
            });
        </script>

        <!-- Mobile Cards -->
        <div class="d-lg-none">
            <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="sp-card p-3 mb-2">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h3 class="fw-600 text-slate-900 text-sm mb-0"><?php echo e($vehicle->name); ?></h3>
                                <?php if($vehicle->type === 'ambulance'): ?>
                                    <span class="badge-red">Ambulance</span>
                                <?php else: ?>
                                    <span class="badge-blue">Umum</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs fw-500 text-slate-700 mb-0"><?php echo e($vehicle->plate_number); ?></p>
                            <p class="text-xs text-slate-600 mt-1 mb-0">
                                <?php echo e($vehicle->brand ?? '-'); ?>

                                <?php if($vehicle->model): ?> / <?php echo e($vehicle->model); ?><?php endif; ?>
                                <?php if($vehicle->year): ?> (<?php echo e($vehicle->year); ?>)<?php endif; ?>
                            </p>
                            <?php if($vehicle->last_km !== null): ?>
                                <p class="text-xs text-slate-700 mt-1 mb-0 fw-500">
                                    KM Terkini: <span class="fw-600"><?php echo e(number_format($vehicle->last_km, 0, ',', '.')); ?> km</span>
                                </p>
                            <?php endif; ?>
                        </div>
                        <?php if($vehicle->is_active): ?>
                            <span class="badge-emerald">Aktif</span>
                        <?php else: ?>
                            <span class="badge-slate">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex align-items-center gap-2 pt-2 border-top border-slate-100">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vehicle.edit')): ?>
                        <a href="<?php echo e(route('admin.vehicles.edit', $vehicle)); ?>"
                            class="btn-action-edit flex-fill">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            Edit
                        </a>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vehicle.delete')): ?>
                        <form action="<?php echo e(route('admin.vehicles.destroy', $vehicle)); ?>" method="POST" class="flex-fill"
                              onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                    class="btn-action-delete w-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="sp-card p-5 text-center text-slate-500 text-xs">
                    Tidak ada data kendaraan
                </div>
            <?php endif; ?>
            <?php if($vehicles->hasPages()): ?>
                <div class="pt-2"><?php echo e($vehicles->links()); ?></div>
            <?php endif; ?>
        </div>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ae6b45c011e855a5545a671a7f3568e)): ?>
<?php $attributes = $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e; ?>
<?php unset($__attributesOriginal7ae6b45c011e855a5545a671a7f3568e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ae6b45c011e855a5545a671a7f3568e)): ?>
<?php $component = $__componentOriginal7ae6b45c011e855a5545a671a7f3568e; ?>
<?php unset($__componentOriginal7ae6b45c011e855a5545a671a7f3568e); ?>
<?php endif; ?>
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\admin\vehicles\index.blade.php ENDPATH**/ ?>