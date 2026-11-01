<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Dashboard Admin — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Admin — SIPETRANS']); ?>
    <div class="container-fluid px-2 px-sm-3 px-md-4 pt-2 pt-sm-3 pb-4 pb-sm-5">
        <!-- Header -->
        <div class="mb-3 mb-sm-4">
            <h1 class="fs-5 fw-bold text-slate-900">Dashboard Admin</h1>
            <p class="text-xs text-slate-500 mt-1">Ringkasan dan monitoring pengajuan transportasi</p>
        </div>

        <!-- Summary Statistics Cards -->
        <div class="rounded-3 border border-slate-200 p-3 mb-3 mb-sm-4" style="background:linear-gradient(135deg,#f0fdfa 0%,#f8fafc 100%);">
            <div class="text-xxs fw-600 text-slate-500 mb-2 text-uppercase" style="letter-spacing:.05em;">Ringkasan Pengajuan</div>
            <div class="row g-2 g-sm-3">
            <?php $__currentLoopData = [
                ['label'=>'Total',          'value'=>$summary['total'],           'color'=>'slate',   'status'=>'',                'path'=>'M9 2a1 1 0 000 2h2a1 1 0 100-2H9zM4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5z'],
                ['label'=>'Diajukan',       'value'=>$summary['diajukan'],        'color'=>'amber',   'status'=>'diajukan',        'path'=>'M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z'],
                ['label'=>'Disetujui',      'value'=>$summary['diproses'],        'color'=>'blue',    'status'=>'diproses',        'path'=>'M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z'],
                ['label'=>'Digunakan',      'value'=>$summary['digunakan'] ?? 0,  'color'=>'cyan',    'status'=>'digunakan',       'path'=>'M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3z'],
                ['label'=>'Selesai',        'value'=>$summary['selesai'],         'color'=>'emerald', 'status'=>'selesai',         'path'=>'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z'],
                ['label'=>'Tidak Disetujui','value'=>$summary['tidak_disetujui'], 'color'=>'red',     'status'=>'tidak_disetujui', 'path'=>'M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $url = $stat['status']
                    ? route('admin.transport.index', ['status' => $stat['status']])
                    : route('admin.transport.index', ['status' => '']);
                $hasPending      = $stat['label'] === 'Diajukan'  && $summary['diajukan'] > 0;
                $hasApprovedToday = $stat['label'] === 'Disetujui' && ($approvedToday ?? 0) > 0;
                $pulseClass = $hasPending ? 'card-diajukan-pulse' : ($hasApprovedToday ? 'card-disetujui-pulse' : '');
                $colorMap = [
                    'slate'   => ['border'=>'border-slate-200',   'icon-bg'=>'#f1f5f9', 'icon-color'=>'#64748b'],
                    'amber'   => ['border'=>'border-amber-200',   'icon-bg'=>'#fef3c7', 'icon-color'=>'#d97706'],
                    'blue'    => ['border'=>'border-blue-200',    'icon-bg'=>'#dbeafe', 'icon-color'=>'#2563eb'],
                    'cyan'    => ['border'=>'border-cyan-200',    'icon-bg'=>'#cffafe', 'icon-color'=>'#0891b2'],
                    'emerald' => ['border'=>'border-emerald-200', 'icon-bg'=>'#d1fae5', 'icon-color'=>'#059669'],
                    'red'     => ['border'=>'border-red-200',     'icon-bg'=>'#fee2e2', 'icon-color'=>'#dc2626'],
                ];
                $c = $colorMap[$stat['color']];
            ?>
            <div class="col-6 col-sm-4 col-lg-2">
                <a href="<?php echo e($url); ?>"
                   class="sp-stat-card <?php echo e($c['border']); ?> text-decoration-none <?php echo e($pulseClass); ?>">
                    <div class="sp-stat-icon shrink-0" style="background:<?php echo e($c['icon-bg']); ?>;">
                        <svg fill="currentColor" viewBox="0 0 20 20" style="width:1rem;height:1rem;color:<?php echo e($c['icon-color']); ?>;">
                            <path fill-rule="evenodd" d="<?php echo e($stat['path']); ?>" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="sp-stat-label d-flex align-items-center gap-1" style="color:<?php echo e($c['icon-color']); ?>;">
                            <?php echo e($stat['label']); ?>

                            <?php if($hasPending): ?>
                                <span class="d-inline-block rounded-circle" style="width:.375rem;height:.375rem;background:#f59e0b;animation:pulse 2s infinite;"></span>
                            <?php elseif($hasApprovedToday): ?>
                                <span class="d-inline-block rounded-circle" style="width:.375rem;height:.375rem;background:#3b82f6;animation:pulse 2s infinite;"></span>
                            <?php endif; ?>
                        </p>
                        <p class="sp-stat-value"><?php echo e($stat['value']); ?></p>
                    </div>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        </div>

        <?php if($summary['diajukan'] > 0 || ($approvedToday ?? 0) > 0): ?>
        
        <?php endif; ?>

        <!-- Latest Requests + Active Vehicles -->
        <div class="row g-3">

            <!-- Tabel Pengajuan Terbaru (2/3) -->
            <div class="col-12 col-xl-8">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between mb-3 gap-2">
                    <div>
                        <h2 class="text-sm fw-bold text-slate-900 mb-0">Pengajuan Terbaru</h2>
                        <p class="text-xs text-slate-500 mb-0">5 pengajuan terakhir</p>
                    </div>
                    <a href="<?php echo e(route('admin.transport.index', ['status' => ''])); ?>"
                       class="d-inline-flex align-items-center gap-1 px-2 py-1 text-xs fw-500 text-emerald-700 rounded align-self-start align-self-sm-auto"
                       style="text-decoration:none;">
                        Lihat Semua
                        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="sp-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="sp-table w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal &amp; Jam</th>
                                    <th>Dibuat</th>
                                    <th class="d-none d-sm-table-cell">Pemohon</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo e(route('admin.transport.show', $item)); ?>"
                                               class="font-mono fw-700 text-teal-700 bg-teal-50 border border-teal-200 px-2 py-1 rounded d-inline-block text-decoration-none"
                                               style="font-size:.75rem;letter-spacing:.03em;">
                                                <?php echo e($item->nomor_pengajuan); ?>

                                            </a>
                                        </td>
                                        <td class="text-slate-700 fw-500 whitespace-nowrap">
                                            <div><?php echo e($item->tanggal->format('d/m/Y')); ?></div>
                                            <div class="text-xxs text-slate-500"><?php echo e(substr($item->jam, 0, 5)); ?></div>
                                        </td>
                                        <td class="whitespace-nowrap">
                                            <div class="text-xs text-slate-700 fw-500"><?php echo e($item->created_at->format('d/m/Y')); ?></div>
                                            <div class="text-xxs text-slate-500"><?php echo e($item->created_at->format('H:i')); ?></div>
                                        </td>
                                        <td class="d-none d-sm-table-cell">
                                            <div class="fw-500 text-slate-900 text-xs"><?php echo e($item->user->full_name ?? $item->pemohon_nama); ?></div>
                                            <div class="text-xxs text-slate-500"><?php echo e($item->user->unit_kerja ?? $item->pemohon_unit); ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-1">
                                                <span class="badge status-badge <?php echo e($item->jenis === 'ambulance' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-blue-100 text-blue-700 border border-blue-200'); ?>"><?php echo e(ucfirst($item->jenis)); ?></span>
                                                <?php if($item->prioritas === 'segera'): ?>
                                                    <span class="badge status-badge badge-red align-self-start">CITO</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                                $statusConfig = match($item->status) {
                                                    'diajukan' => ['badge' => 'badge-amber', 'label' => 'Diajukan'],
                                                    'diproses' => ['badge' => 'badge-blue', 'label' => 'Disetujui'],
                                                    'digunakan' => ['badge' => 'badge-cyan', 'label' => 'Digunakan'],
                                                    'selesai' => ['badge' => 'badge-emerald', 'label' => 'Selesai'],
                                                    'tidak_disetujui' => ['badge' => 'badge-red', 'label' => 'Tidak Disetujui'],
                                                    default => ['badge' => 'badge-slate', 'label' => ucfirst($item->status)]
                                                };
                                            ?>
                                            <span class="badge status-badge <?php echo e($statusConfig['badge']); ?>">
                                                <?php echo e($statusConfig['label']); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="px-2 px-sm-3 py-4 text-center">
                                            <div class="d-flex flex-column align-items-center gap-2">
                                                <svg style="width:2.5rem;height:2.5rem;" class="text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <p class="text-slate-500 fw-500 text-xs mb-0">Belum ada pengajuan</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card Kendaraan Sedang Digunakan (1/3) -->
            <div class="col-12 col-xl-4">
                <div class="mb-3">
                    <h2 class="text-sm fw-bold text-slate-900 mb-0">Sedang Digunakan</h2>
                    <p class="text-xs text-slate-500 mb-0">Kendaraan aktif saat ini</p>
                </div>

                <div class="sp-card overflow-hidden ring-1 ring-cyan-200">
                    <?php if($activeVehicles->isEmpty()): ?>
                        <div class="px-4 py-5 text-center">
                            <svg style="width:2rem;height:2rem;" class="text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-slate-500 fw-500 mb-0">Tidak ada kendaraan</p>
                            <p class="text-xxs text-slate-400 mt-1 mb-0">yang sedang digunakan</p>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-slate-100">
                            <?php $__currentLoopData = $activeVehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('admin.transport.show', $v)); ?>"
                                   class="d-flex align-items-start gap-2 px-3 py-2 text-decoration-none" style="transition:background .1s;" onmouseover="this.style.background='#ecfeff'" onmouseout="this.style.background=''">
                                    <div class="mt-1 flex-shrink-0 d-flex align-items-center justify-content-center rounded bg-cyan-100" style="width:1.75rem;height:1.75rem;">
                                        <svg style="width:.875rem;height:.875rem;color:#0e7490;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM3 4h13l3 5v4H3V4z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="text-xs fw-600 text-slate-900 truncate">
                                            <?php echo e($v->unit_mobil ?? '-'); ?>

                                        </div>
                                        <div class="text-xxs text-slate-500 mt-1">
                                            <?php echo e($v->tanggal->format('d/m/Y')); ?> <?php echo e(substr($v->jam, 0, 5)); ?>

                                            <span class="text-slate-400">–</span>
                                            <?php if($v->tanggal_sampai && $v->jam_sampai): ?>
                                                <?php echo e($v->tanggal_sampai->format('d/m/Y')); ?> <?php echo e(substr($v->jam_sampai, 0, 5)); ?>

                                            <?php else: ?>
                                                Sampai Selesai
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-xxs text-slate-400 truncate mt-1">
                                            <?php echo e($v->user->full_name ?? $v->pemohon_nama); ?>

                                        </div>
                                    </div>
                                    <?php if($v->prioritas === 'segera'): ?>
                                        <span class="flex-shrink-0 badge status-badge badge-red">CITO</span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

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
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>