<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Edit Pengguna — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Edit Pengguna — SIPETRANS']); ?>
    <div class="px-3 pt-3 pb-4" style="max-width:48rem;margin:0 auto;"
         x-data="Object.assign(usernameGenEdit('<?php echo e(old('nama_lengkap', $user->full_name)); ?>', '<?php echo e($user->username); ?>'), { editPriorityLevel: '<?php echo e(old('priority_level', $user->priority_level ?? 0)); ?>' })">

        <div class="d-flex align-items-center gap-2 mb-3">
            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="btn btn-sp-outline d-inline-flex align-items-center gap-1 text-xs fw-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <h1 class="text-sm fw-bold text-slate-800 mb-0">Edit User — <span class="text-slate-500 fw-normal"><?php echo e($user->full_name); ?></span></h1>
        </div>

        <div class="sp-card p-4">
            <form action="<?php echo e(route('admin.users.update', $user)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" x-model="namaLengkap" @input="generateUsername()" required
                               class="form-control form-control-sm">
                        <p class="mt-1 text-xxs text-slate-400">Gelar belakang dipisah koma. Contoh: Budi, S.Kom.</p>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Username (otomatis)</label>
                        <input type="text" readonly :value="username"
                               class="form-control form-control-sm bg-slate-50 text-slate-500 font-monospace" style="cursor:not-allowed;">
                        <p class="mt-1 text-xxs text-slate-400">Dibuat otomatis dari nama</p>
                    </div>
                </div>

                
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">NIP</label>
                        <input type="text" name="nip" value="<?php echo e(old('nip', $user->nip)); ?>" placeholder="Nomor Induk Pegawai"
                               class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Password</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                               class="form-control form-control-sm <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['password'];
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
                        <label class="form-label text-xxs fw-600 text-slate-600">Unit Kerja</label>
                        <?php ($currentUnit = old('unit_kerja', $user->unit_kerja)); ?>
                        <?php ($unitOptions = collect($units)->map(fn($u) => ['value' => $u->nama_unit, 'label' => $u->nama_unit])->values()); ?>
                        <?php if($currentUnit && ! $units->contains('nama_unit', $currentUnit)): ?>
                            <?php ($unitOptions->push(['value' => $currentUnit, 'label' => $currentUnit.' (nilai lama)'])); ?>
                        <?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal93f56a9791a1857c74a51e0e80d6e731 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchable-select','data' => ['name' => 'unit_kerja','options' => $unitOptions->all(),'selected' => $currentUnit,'placeholder' => '-- Pilih Unit --']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchable-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'unit_kerja','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($unitOptions->all()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentUnit),'placeholder' => '-- Pilih Unit --']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $attributes = $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $component = $__componentOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Posisi Pekerjaan</label>
                        <input type="text" name="posisi_pekerjaan" value="<?php echo e(old('posisi_pekerjaan', $user->posisi_pekerjaan)); ?>"
                               class="form-control form-control-sm">
                    </div>
                </div>

                
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Profesi</label>
                        <select name="profesi" class="form-select form-select-sm">
                            <option value="">-- Pilih Profesi --</option>
                            <option value="MEDIS" <?php echo e(old('profesi', $user->profesi) == 'MEDIS' ? 'selected' : ''); ?>>MEDIS</option>
                            <option value="NON MEDIS" <?php echo e(old('profesi', $user->profesi) == 'NON MEDIS' ? 'selected' : ''); ?>>NON MEDIS</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Jabatan</label>
                        <?php ($currentJabatan = old('jabatan', $user->jabatan)); ?>
                        <?php ($jabatanOptions = collect($jobRoles)->map(fn($j) => ['value' => $j->nama_role, 'label' => $j->nama_role])->values()); ?>
                        <?php if($currentJabatan && ! $jobRoles->contains('nama_role', $currentJabatan)): ?>
                            <?php ($jabatanOptions->push(['value' => $currentJabatan, 'label' => $currentJabatan.' (nilai lama)'])); ?>
                        <?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal93f56a9791a1857c74a51e0e80d6e731 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchable-select','data' => ['name' => 'jabatan','options' => $jabatanOptions->all(),'selected' => $currentJabatan,'placeholder' => '-- Pilih Jabatan --']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchable-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'jabatan','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($jabatanOptions->all()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentJabatan),'placeholder' => '-- Pilih Jabatan --']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $attributes = $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $component = $__componentOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
                    </div>
                </div>

                
                <div class="row g-3 mb-2">
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Role *</label>
                        <?php if (isset($component)) { $__componentOriginal93f56a9791a1857c74a51e0e80d6e731 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchable-select','data' => ['name' => 'role_id','options' => collect($roles)->map(fn($r) => ['value' => $r->id, 'label' => $r->label])->values()->all(),'selected' => old('role_id', $user->primaryRole()?->id),'placeholder' => '-- Pilih Role --','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchable-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'role_id','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($roles)->map(fn($r) => ['value' => $r->id, 'label' => $r->label])->values()->all()),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('role_id', $user->primaryRole()?->id)),'placeholder' => '-- Pilih Role --','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $attributes = $__attributesOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__attributesOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731)): ?>
<?php $component = $__componentOriginal93f56a9791a1857c74a51e0e80d6e731; ?>
<?php unset($__componentOriginal93f56a9791a1857c74a51e0e80d6e731); ?>
<?php endif; ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xxs fw-600 text-slate-600">Level Prioritas</label>
                        <select name="priority_level" x-model="editPriorityLevel"
                                class="form-select form-select-sm">
                            <option value="0">Normal</option>
                            <option value="1">Prioritas Tinggi</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 pt-2 border-top border-slate-100">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user.edit')): ?>
                    <button type="submit" class="btn btn-sp-primary text-xs fw-600">Update</button>
                    <?php endif; ?>
                    <a href="<?php echo e(route('admin.users.index')); ?>"
                       class="btn btn-sp-outline text-xs fw-600">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function usernameGenEdit(initialNama, initialUsername) {
            return {
                namaLengkap: initialNama,
                username: initialUsername,
                generateUsername() {
                    const raw = (this.namaLengkap.split(',')[0] || '').trim();
                    if (!raw) { this.username = ''; return; }
                    const parts = raw.split(/\s+/);
                    const w1 = (parts[0] || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                    const w2raw = parts[1] ? parts[1].toLowerCase().replace(/[^a-z0-9]/g, '') : null;
                    this.username = (w2raw && w2raw !== '') ? `${w1}.${w2raw}` : w1;
                }
            }
        }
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
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\admin\users\edit.blade.php ENDPATH**/ ?>