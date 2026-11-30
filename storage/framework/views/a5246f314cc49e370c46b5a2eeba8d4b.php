<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Edit Unit — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Edit Unit — SIPETRANS']); ?>
    <div class="px-3 pt-3 pb-4" style="max-width:42rem;margin:0 auto;">

        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="<?php echo e(route('admin.units.index')); ?>"
               class="btn btn-sp-outline d-inline-flex align-items-center gap-1 text-xs fw-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <h1 class="text-sm fw-bold text-slate-800 mb-0">Edit Unit — <span class="text-slate-500 fw-normal"><?php echo e($unit->nama_unit); ?></span></h1>
        </div>

        <div class="sp-card p-4">
            <form action="<?php echo e(route('admin.units.update', $unit)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Kode Unit *</label>
                        <input type="text" name="kode_unit" value="<?php echo e(old('kode_unit', $unit->kode_unit)); ?>" required
                               class="form-control form-control-sm <?php $__errorArgs = ['kode_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['kode_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback text-xxs"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Nama Unit *</label>
                        <input type="text" name="nama_unit" value="<?php echo e(old('nama_unit', $unit->nama_unit)); ?>" required
                               class="form-control form-control-sm <?php $__errorArgs = ['nama_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['nama_unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback text-xxs"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Status</label>
                        <select name="status_unit" class="form-select form-select-sm">
                            <option value="aktif" <?php if(old('status_unit', $unit->status_unit) === 'aktif'): echo 'selected'; endif; ?>>Aktif</option>
                            <option value="non-aktif" <?php if(old('status_unit', $unit->status_unit) === 'non-aktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label text-xxs fw-600 text-slate-600">Deskripsi</label>
                    <textarea name="deskripsi_unit" rows="2"
                              class="form-control form-control-sm"><?php echo e(old('deskripsi_unit', $unit->deskripsi_unit)); ?></textarea>
                </div>
                <div class="d-flex align-items-center gap-2 pt-2 border-top border-slate-100">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('unit.edit')): ?>
                    <button type="submit" class="btn btn-sp-primary text-xs fw-600">Update</button>
                    <?php endif; ?>
                    <a href="<?php echo e(route('admin.units.index')); ?>"
                       class="btn btn-sp-outline text-xs fw-600">Batal</a>
                </div>
            </form>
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
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\admin\units\edit.blade.php ENDPATH**/ ?>