<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Riwayat Tugas — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Riwayat Tugas — SIPETRANS']); ?>
    <div class="mx-auto px-3 pt-3 pb-20" style="max-width:64rem;" data-driver-page>

        
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="fw-bold text-slate-900 mb-0" style="font-size:1rem;">Riwayat Perjalanan</h1>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <p class="text-xxs text-slate-500 mb-0"><?php echo e($driver->name); ?></p>
                    <span class="badge-slate"><?php echo e($historyRequests->total()); ?> total</span>
                </div>
            </div>
            <a href="<?php echo e(route('driver.dashboard')); ?>"
               class="d-inline-flex align-items-center gap-1 px-3 py-2 rounded border border-slate-200 bg-white text-xs fw-500 text-slate-600 text-decoration-none">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="sp-card overflow-hidden">

            
            <form method="GET" action="<?php echo e(route('driver.history')); ?>" id="driver-history-filter"
                  class="d-flex flex-wrap gap-2 px-3 py-2 border-bottom border-slate-200 bg-slate-50">
                <select name="status" class="form-select form-select-sm text-xs" style="width:auto;">
                    <option value="">Semua Status</option>
                    <option value="selesai" <?php if(request('status') === 'selesai'): echo 'selected'; endif; ?>>Selesai</option>
                    <option value="tidak_disetujui" <?php if(request('status') === 'tidak_disetujui'): echo 'selected'; endif; ?>>Ditolak</option>
                </select>
                <select name="jenis" class="form-select form-select-sm text-xs" style="width:auto;">
                    <option value="">Semua Jenis</option>
                    <option value="umum" <?php if(request('jenis') === 'umum'): echo 'selected'; endif; ?>>Umum</option>
                    <option value="ambulance" <?php if(request('jenis') === 'ambulance'): echo 'selected'; endif; ?>>Ambulance</option>
                </select>
                <input type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>"
                       class="form-control form-control-sm text-xs" style="width:auto;">
                <?php if(request()->hasAny(['status','tanggal','jenis'])): ?>
                    <a href="<?php echo e(route('driver.history')); ?>"
                       class="d-inline-flex align-items-center px-2 py-1 rounded border border-slate-200 bg-white text-xxs fw-500 text-slate-500 text-decoration-none">
                        Reset
                    </a>
                <?php endif; ?>
            </form>

            <?php if($historyRequests->isEmpty()): ?>
                <div class="p-5 text-center">
                    <svg class="text-slate-300 mx-auto mb-2" width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-xs text-slate-500 fw-500 mb-0">
                        <?php echo e(request()->hasAny(['status','tanggal','jenis']) ? 'Tidak ada data sesuai filter' : 'Belum ada riwayat perjalanan'); ?>

                    </p>
                </div>
            <?php else: ?>

                
                <div class="d-none d-md-block overflow-x-auto">
                    <table class="sp-table w-100">
                        <thead>
                            <tr>
                                <th>No. Pengajuan</th>
                                <th>Pemohon</th>
                                <th>Jenis</th>
                                <th>Tanggal &amp; Waktu</th>
                                <th>Kendaraan</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $historyRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo e(route('driver.detail', $item)); ?>"
                                           class="font-mono fw-700 text-teal-700 bg-teal-50 border border-teal-200 px-2 py-1 rounded d-inline-block text-decoration-none"
                                           style="font-size:.75rem;letter-spacing:.03em;">
                                            <?php echo e($item->nomor_pengajuan); ?>

                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-600 text-xs text-slate-900"><?php echo e($item->user->full_name ?? $item->pemohon_nama); ?></div>
                                        <div class="text-xxs text-slate-500"><?php echo e($item->user->unit_kerja ?? $item->pemohon_unit); ?></div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="badge status-badge <?php echo e($item->jenis === 'ambulance' ? 'bg-red-100 text-red-700 border border-red-200' : 'badge-emerald'); ?>">
                                                <?php echo e(ucfirst($item->jenis)); ?>

                                            </span>
                                            <?php if($item->prioritas === 'segera'): ?>
                                                <span class="badge status-badge badge-red">CITO</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-xs text-slate-700 fw-500 whitespace-nowrap"><?php echo e($item->tanggal->format('d/m/Y')); ?></div>
                                        <div class="text-xxs text-slate-500 whitespace-nowrap"><?php echo e(substr($item->jam, 0, 5)); ?>

                                            <?php if($item->jam_sampai): ?> - <?php echo e(substr($item->jam_sampai, 0, 5)); ?> <?php else: ?> - selesai <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($item->unit_mobil): ?>
                                            <div class="text-xs text-slate-700 fw-500 text-capitalize"><?php echo e(str_replace('_', ' ', $item->unit_mobil)); ?></div>
                                            <?php if($item->plat_nomor): ?>
                                                <div class="text-xxs text-slate-500 font-mono"><?php echo e($item->plat_nomor); ?></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-xxs text-slate-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item->alamat_tujuan): ?>
                                            <div class="text-xs text-slate-600" style="max-width:16rem;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?php echo e($item->alamat_tujuan); ?></div>
                                        <?php else: ?>
                                            <span class="text-xxs text-slate-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $badgeMap = ['diajukan' => 'badge-amber', 'diproses' => 'badge-blue', 'digunakan' => 'badge-cyan', 'selesai' => 'badge-emerald', 'tidak_disetujui' => 'badge-red'];
                                            $badgeClass = $badgeMap[$item->status] ?? 'badge-slate';
                                            $label = match($item->status) {
                                                'diproses' => 'Disetujui',
                                                'digunakan' => 'Digunakan',
                                                'tidak_disetujui' => 'Ditolak',
                                                default => ucfirst($item->status)
                                            };
                                        ?>
                                        <span class="badge status-badge <?php echo e($badgeClass); ?> whitespace-nowrap">
                                            <?php echo e($label); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('driver.detail', $item)); ?>" class="btn btn-sp-primary btn-sm d-inline-flex align-items-center gap-1 whitespace-nowrap" style="font-size:.625rem;">
                                            <svg style="width:.75rem;height:.75rem;" fill="none" stroke="white" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="d-md-none divide-y divide-slate-200">
                    <?php $__currentLoopData = $historyRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3" style="transition:background .1s;">
                            <!-- Header -->
                            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-600 text-sm text-slate-900 truncate"><?php echo e($item->user->full_name ?? $item->pemohon_nama); ?></div>
                                    <div class="text-xs text-slate-500 truncate"><?php echo e($item->user->unit_kerja ?? $item->pemohon_unit); ?></div>
                                </div>
                                <?php
                                    $badgeMap2 = ['diajukan' => 'badge-amber', 'diproses' => 'badge-blue', 'digunakan' => 'badge-cyan', 'selesai' => 'badge-emerald', 'tidak_disetujui' => 'badge-red'];
                                    $badgeClass2 = $badgeMap2[$item->status] ?? 'badge-slate';
                                    $label2 = match($item->status) {
                                        'diproses' => 'Disetujui',
                                        'digunakan' => 'Digunakan',
                                        'tidak_disetujui' => 'Ditolak',
                                        default => ucfirst($item->status)
                                    };
                                ?>
                                <span class="badge status-badge <?php echo e($badgeClass2); ?> whitespace-nowrap">
                                    <?php echo e($label2); ?>

                                </span>
                            </div>

                            <!-- Badges -->
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="font-mono text-xs fw-600 text-teal-700 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded">
                                    <?php echo e($item->nomor_pengajuan); ?>

                                </span>
                                <span class="badge status-badge <?php echo e($item->jenis === 'ambulance' ? 'bg-red-100 text-red-700' : 'badge-emerald'); ?>">
                                    <?php echo e(ucfirst($item->jenis)); ?>

                                </span>
                                <?php if($item->prioritas === 'segera'): ?>
                                    <span class="badge status-badge badge-red">CITO</span>
                                <?php endif; ?>
                            </div>

                            <!-- Details -->
                            <div class="mb-3 text-xs">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <svg style="width:1rem;height:1rem;" class="text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-slate-700 fw-500"><?php echo e($item->tanggal->format('d M Y')); ?></span>
                                    <span class="text-slate-500"><?php echo e(substr($item->jam, 0, 5)); ?> - <?php echo e($item->jam_sampai ? substr($item->jam_sampai, 0, 5) : 'selesai'); ?></span>
                                </div>

                                <?php if($item->unit_mobil): ?>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <svg style="width:1rem;height:1rem;" class="text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <span class="text-slate-700 text-capitalize"><?php echo e(str_replace('_', ' ', $item->unit_mobil)); ?></span>
                                        <?php if($item->plat_nomor): ?>
                                            <span class="text-slate-500 font-mono text-xxs">(<?php echo e($item->plat_nomor); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if($item->alamat_tujuan): ?>
                                    <div class="d-flex align-items-start gap-2">
                                        <svg style="width:1rem;height:1rem;" class="text-slate-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-slate-600 flex-grow-1" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;"><?php echo e($item->alamat_tujuan); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Action Button -->
                            <div class="d-flex flex-column gap-2">
                                <a href="<?php echo e(route('driver.detail', $item)); ?>" class="btn btn-sp-primary btn-sm w-100 text-center text-xs fw-600">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($historyRequests->hasPages()): ?>
                    <div class="px-3 py-3 bg-slate-50 border-top border-slate-200">
                        <?php echo e($historyRequests->links()); ?>

                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('driver-history-filter');
            if (!form) return;
            let timer;
            function submitClean(delay) {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    form.querySelectorAll('input, select').forEach(el => { if (el.value === '') el.disabled = true; });
                    form.submit();
                }, delay);
            }
            form.querySelectorAll('input[type="date"]').forEach(el => el.addEventListener('input', () => submitClean(300)));
            form.querySelectorAll('select').forEach(el => el.addEventListener('change', () => submitClean(0)));
        });
    </script>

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
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\driver\history.blade.php ENDPATH**/ ?>