<?php if (isset($component)) { $__componentOriginal7ae6b45c011e855a5545a671a7f3568e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ae6b45c011e855a5545a671a7f3568e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'a89a0dd5c06a3b1de45b67b1b178f624::app','data' => ['title' => 'Pengajuan Ambulans — SIPETRANS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengajuan Ambulans — SIPETRANS']); ?>
<div style="max-width:56rem;margin:0 auto;">


<?php if($errors->any()): ?>
<div class="alert alert-danger d-flex align-items-start gap-2 py-2 px-3 mb-2">
    <svg class="flex-shrink-0 mt-0.5" width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
    </svg>
    <div>
        <div class="fw-600 mb-1">Periksa kembali data yang diisi:</div>
        <ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
    </div>
</div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('pengajuan.ambulance.store')); ?>" id="ambulanceForm"
      x-data="{ sampaiSelesai: <?php echo e(old('sampai_selesai') ? 'true' : 'false'); ?> }">
    <?php echo csrf_field(); ?>

    <div class="sp-card overflow-hidden">
        
        <div style="height:.25rem;background:linear-gradient(to right,#007774,#81bd41);"></div>
        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-slate-200" style="background:#f8fafc;">
            <div>
                <div class="fw-700 text-slate-800">Form Pengajuan Ambulance</div>
                <div class="text-xxs text-slate-500">Lengkapi data antar/jemput pasien</div>
            </div>
            <a href="<?php echo e(route('pengajuan.choose')); ?>" class="text-xxs fw-500 text-slate-500 text-decoration-none">← Kembali</a>
        </div>

        <div class="p-3">

            
            <div class="row g-2 mb-2">
                <div class="col-sm-5">
                    <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Unit Kerja</label>
                    <input value="<?php echo e(auth()->user()->unit_kerja ?? '-'); ?>" readonly
                        class="form-control form-control-sm bg-slate-50 text-slate-700 fw-500">
                </div>
                <div class="col-sm-7">
                    <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Jenis Layanan <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2">
                        <label class="flex-fill d-flex align-items-center justify-content-center gap-1 border rounded cursor-pointer py-1 px-2 sp-radio-card" style="font-size:0.75rem;">
                            <input type="radio" name="purpose" value="antar" class="form-check-input m-0"
                                <?php if(old('purpose')==='antar'): echo 'checked'; endif; ?> onchange="updateAlamatForm('antar')">
                            <span class="fw-600">Antar</span>
                        </label>
                        <label class="flex-fill d-flex align-items-center justify-content-center gap-1 border rounded cursor-pointer py-1 px-2 sp-radio-card" style="font-size:0.75rem;">
                            <input type="radio" name="purpose" value="jemput" class="form-check-input m-0"
                                <?php if(old('purpose')==='jemput'): echo 'checked'; endif; ?> onchange="updateAlamatForm('jemput')">
                            <span class="fw-600">Jemput</span>
                        </label>
                    </div>
                    <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="rounded border border-slate-200 p-2 mb-2" style="background:#f8fafc;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <span class="fw-600 text-slate-800">Waktu Penggunaan</span>
                    <label class="d-flex align-items-center gap-1 cursor-pointer select-none mb-0">
                        <input type="checkbox" name="sampai_selesai" value="1" x-model="sampaiSelesai"
                            class="form-check-input m-0" style="width:.875rem;height:.875rem;"
                            <?php echo e(old('sampai_selesai') ? 'checked' : ''); ?>>
                        <span class="text-xxs fw-600 text-slate-700">Sampai Selesai</span>
                    </label>
                </div>
                <div class="row g-2">
                    <div class="col-6 col-sm-3">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Tgl Dari <span class="text-danger">*</span></label>
                        <input type="text" id="tanggal_display" placeholder="dd/mm/yyyy" autocomplete="off"
                            class="form-control form-control-sm cursor-pointer">
                        <input type="hidden" name="tanggal" id="tanggal" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>">
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Jam Dari <span class="text-danger">*</span></label>
                        <input type="text" id="jam" name="jam" value="<?php echo e(old('jam')); ?>" placeholder="HH:mm" required autocomplete="off"
                            pattern="^([01][0-9]|2[0-3]):[0-5][0-9]$" maxlength="5" inputmode="numeric"
                            class="form-control form-control-sm cursor-pointer">
                    </div>
                    <div class="col-6 col-sm-3" x-show="!sampaiSelesai && true">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Tgl Sampai <span class="text-danger">*</span></label>
                        <input type="text" id="tanggal_sampai_display" placeholder="dd/mm/yyyy" autocomplete="off"
                            class="form-control form-control-sm cursor-pointer">
                        <input type="hidden" name="tanggal_sampai" id="tanggal_sampai" value="<?php echo e(old('tanggal_sampai', date('Y-m-d'))); ?>">
                    </div>
                    <div class="col-6 col-sm-3" x-show="!sampaiSelesai">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Jam Sampai <span class="text-danger">*</span></label>
                        <input type="text" id="jam_sampai" name="jam_sampai" value="<?php echo e(old('jam_sampai')); ?>" placeholder="HH:mm" autocomplete="off"
                            pattern="^([01][0-9]|2[0-3]):[0-5][0-9]$" maxlength="5" inputmode="numeric"
                            class="form-control form-control-sm cursor-pointer">
                    </div>
                </div>

                
                <div x-show="sampaiSelesai" class="mt-2 d-flex align-items-center gap-1 text-xxs text-teal-700 rounded px-2 py-1" style="background:#f0fdfa;border:1px solid #99f6e4;">
                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Waktu selesai dicatat otomatis saat kendaraan kembali
                </div>

                
                <div class="mt-2 d-flex align-items-center gap-2">
                    <button id="checkAvailabilityBtn" type="button"
                        class="d-inline-flex align-items-center gap-1 rounded px-2 py-1 text-white fw-600 border-0"
                        style="font-size:.6875rem;background:#007774;">
                        <svg width="11" height="11" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Cek Ketersediaan
                    </button>
                    <span id="availabilityStatus" class="text-xxs fw-600"></span>
                </div>
            </div>

            
            <div class="row g-2 mb-2">
                <div class="col-sm-5">
                    <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Tingkat Kebutuhan <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2">
                        <label class="flex-fill d-flex align-items-center gap-1 border rounded cursor-pointer px-2 py-1 sp-radio-card" style="font-size:.6875rem;">
                            <input type="radio" name="prioritas" value="segera" class="form-check-input m-0" <?php if(old('prioritas')==='segera'): echo 'checked'; endif; ?>>
                            <div class="flex-fill"><div class="fw-600">Cito</div><div class="text-xxs text-slate-500">Emergency</div></div>
                            <span class="badge-red">URGENT</span>
                        </label>
                        <label class="flex-fill d-flex align-items-center gap-1 border rounded cursor-pointer px-2 py-1 sp-radio-card" style="font-size:.6875rem;">
                            <input type="radio" name="prioritas" value="biasa" class="form-check-input m-0" <?php if(old('prioritas')==='biasa'): echo 'checked'; endif; ?>>
                            <div class="flex-fill"><div class="fw-600">Biasa</div><div class="text-xxs text-slate-500">Normal</div></div>
                            <span class="badge-cyan">NORMAL</span>
                        </label>
                    </div>
                    <?php $__errorArgs = ['prioritas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-sm-7" id="alamatSection">
                    <div id="alamatTujuanDiv" style="display:none;">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Alamat Tujuan <span class="text-danger">*</span></label>
                        <textarea name="alamat_tujuan" rows="3" class="form-control form-control-sm" placeholder="Alamat lengkap lokasi tujuan"><?php echo e(old('alamat_tujuan')); ?></textarea>
                        <?php $__errorArgs = ['alamat_tujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div id="alamatAsalDiv" style="display:none;">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Alamat Asal (Jemput) <span class="text-danger">*</span></label>
                        <textarea name="alamat_asal" rows="3" class="form-control form-control-sm" placeholder="Alamat lengkap lokasi penjemputan"><?php echo e(old('alamat_asal')); ?></textarea>
                        <?php $__errorArgs = ['alamat_asal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            
            <div class="rounded border border-slate-200 p-2" style="background:#f8fafc;">
                <div class="fw-600 text-slate-800 mb-2">Identitas Pasien</div>
                <div class="row g-2">
                    <div class="col-sm-3">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">No. Rekam Medis</label>
                        <input name="pasien_no_rm" value="<?php echo e(old('pasien_no_rm')); ?>" placeholder="No. RM"
                            class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Nama Pasien <span class="text-danger">*</span></label>
                        <input name="pasien_nama" required value="<?php echo e(old('pasien_nama')); ?>" placeholder="Nama lengkap pasien"
                            class="form-control form-control-sm fw-500">
                        <?php $__errorArgs = ['pasien_nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label text-xxs fw-600 text-slate-600 mb-1">Alamat Pasien <span class="text-danger">*</span></label>
                        <input name="alamat_pasien" required value="<?php echo e(old('alamat_pasien')); ?>" placeholder="Alamat lengkap pasien"
                            class="form-control form-control-sm">
                        <?php $__errorArgs = ['alamat_pasien'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-xxs text-danger mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top border-slate-200" style="background:#f8fafc;">
            <a href="<?php echo e(route('pengajuan.choose')); ?>" class="text-xxs fw-500 text-slate-500 text-decoration-none">← Kembali</a>
            <button id="submitBtn" type="submit"
                class="d-inline-flex align-items-center gap-1 rounded px-3 py-1 text-white fw-600 border-0"
                style="font-size:.75rem;background:#007774;">
                <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                <span id="submitBtnText">Kirim Pengajuan</span>
            </button>
        </div>
    </div>
</form>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
function updateAlamatForm(purpose) {
    document.getElementById('alamatTujuanDiv').style.display = purpose === 'antar' ? 'block' : 'none';
    document.getElementById('alamatAsalDiv').style.display  = purpose === 'jemput' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', function() {
    const p = document.querySelector('input[name="purpose"]:checked');
    if (p) updateAlamatForm(p.value);
});

(function(){
    const btn = document.getElementById('checkAvailabilityBtn');
    const statusEl = document.getElementById('availabilityStatus');
    const submitBtn = document.getElementById('submitBtn');
    if (!btn) return;

    function isSampaiSelesai() { const c = document.querySelector('input[name="sampai_selesai"]'); return c && c.checked; }

    // Cek ketersediaan hanya bersifat informatif — JANGAN kunci tombol submit.
    // Pengajuan ambulance (terutama Cito) harus tetap bisa dikirim walau unit penuh,
    // biar admin yang mengatur antrean. Tombol sebelumnya di-disabled permanen
    // sehingga terkesan "ga jalan".
    function resetCheck() {
        submitBtn.disabled = false;
        statusEl.textContent = 'Klik "Cek Ketersediaan" untuk info unit (opsional)';
        statusEl.className = 'text-xxs fw-600 text-slate-500';
    }

    const form = btn.closest('form');
    ['tanggal','jam','tanggal_sampai','jam_sampai'].forEach(n => {
        const el = form.querySelector(`[name="${n}"]`);
        if (el) { el.addEventListener('change', resetCheck); el.addEventListener('input', resetCheck); }
    });
    form.querySelector('input[name="sampai_selesai"]')?.addEventListener('change', resetCheck);

    btn.addEventListener('click', async function() {
        const tanggal = form.querySelector('input[name="tanggal"]').value;
        const jam = form.querySelector('input[name="jam"]').value;
        const ss = isSampaiSelesai();
        const tanggal_sampai = ss ? tanggal : form.querySelector('input[name="tanggal_sampai"]').value;
        const jam_sampai = ss ? '23:59' : form.querySelector('input[name="jam_sampai"]').value;

        if (!tanggal || !jam || !tanggal_sampai || !jam_sampai) {
            statusEl.textContent = 'Lengkapi tanggal dan jam terlebih dahulu';
            statusEl.className = 'text-xxs fw-600 text-amber-600';
            return;
        }
        statusEl.textContent = 'Memeriksa…';
        statusEl.className = 'text-xxs fw-600 text-slate-600';

        const url = new URL('<?php echo e(route('pengajuan.ambulance.check')); ?>', window.location.origin);
        url.searchParams.set('tanggal', tanggal);
        url.searchParams.set('jam', jam);
        url.searchParams.set('tanggal_sampai', tanggal_sampai);
        url.searchParams.set('jam_sampai', jam_sampai);

        try {
            const data = await fetch(url.toString(), { credentials: 'same-origin' }).then(r => r.json());
            if (data.total_units === 0) {
                statusEl.textContent = '⚠ Belum ada unit ambulance aktif — pengajuan tetap bisa dikirim, admin akan menindaklanjuti';
                statusEl.className = 'text-xxs fw-600 text-amber-600';
            } else if (data.available) {
                statusEl.textContent = `✓ Tersedia (${data.available_units}/${data.total_units} unit)`;
                statusEl.className = 'text-xxs fw-600 text-emerald-600';
            } else {
                statusEl.textContent = `⚠ Unit penuh (${data.available_units}/${data.total_units}) — pengajuan tetap bisa dikirim dan akan diantrekan`;
                statusEl.className = 'text-xxs fw-600 text-amber-600';
            }
            submitBtn.disabled = false;
        } catch {
            statusEl.textContent = '⚠ Gagal cek ketersediaan — pengajuan tetap bisa dikirim';
            statusEl.className = 'text-xxs fw-600 text-amber-600';
            submitBtn.disabled = false;
        }
    });
    resetCheck();
})();

function initFlatpickr() {
    if (typeof flatpickr === 'undefined') { setTimeout(initFlatpickr, 50); return; }
    const cfg = { dateFormat:'Y-m-d', altInput:true, altFormat:'d/m/Y', allowInput:false, minDate:'today', locale:{firstDayOfWeek:1} };
    flatpickr('#tanggal_display', { ...cfg, defaultDate: document.getElementById('tanggal').value || new Date(),
        onChange(_, d) { document.getElementById('tanggal').value = d; document.getElementById('tanggal').dispatchEvent(new Event('change'));
            const fp = document.getElementById('tanggal_sampai_display')?._flatpickr; if (fp) fp.set('minDate', d); }
    });
    flatpickr('#tanggal_sampai_display', { ...cfg, defaultDate: document.getElementById('tanggal_sampai').value || new Date(),
        onChange(_, d) { document.getElementById('tanggal_sampai').value = d; document.getElementById('tanggal_sampai').dispatchEvent(new Event('change')); }
    });
}

function initTimePickers() {
    if (typeof flatpickr === 'undefined') { setTimeout(initTimePickers, 50); return; }
    // Time-only picker format 24 jam (HH:mm). time_24hr menghilangkan AM/PM di semua browser/HP
    // (tampilan <input type="time"> native mengikuti locale browser/OS sehingga tidak bisa dipaksa 24 jam via HTML).
    const timeCfg = { enableTime:true, noCalendar:true, dateFormat:'H:i', time_24hr:true,
        minuteIncrement:1, allowInput:true, disableMobile:true };
    ['#jam', '#jam_sampai'].forEach(sel => {
        const el = document.querySelector(sel);
        if (!el || el._flatpickr) return;
        flatpickr(el, { ...timeCfg, defaultDate: el.value || null,
            onChange(_, d) { el.value = d; el.dispatchEvent(new Event('input')); el.dispatchEvent(new Event('change')); }
        });
    });
}

document.getElementById('ambulanceForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('submitBtn');
    if (btn.dataset.submitted === '1') { e.preventDefault(); return; }
    btn.dataset.submitted = '1'; btn.disabled = true;
    document.getElementById('submitBtnText').textContent = 'Mengirim…';
});

document.addEventListener('DOMContentLoaded', function() {
    initFlatpickr();
    initTimePickers();

    function getMinJam(tanggalVal) {
        const t = new Date();
        const ts = t.getFullYear()+'-'+String(t.getMonth()+1).padStart(2,'0')+'-'+String(t.getDate()).padStart(2,'0');
        if (tanggalVal === ts) return String(t.getHours()).padStart(2,'0')+':'+String(t.getMinutes()).padStart(2,'0');
        return null;
    }
    function showJamError(inp, msg) {
        clearJamError(inp); inp.classList.add('is-invalid');
        const e = document.createElement('div'); e.className = 'jam-error-msg text-xxs text-danger mt-1'; e.textContent = msg;
        inp.parentNode.appendChild(e);
    }
    function clearJamError(inp) {
        inp.classList.remove('is-invalid');
        inp.parentNode.querySelector('.jam-error-msg')?.remove();
    }
    const jamValidators = {};
    function isJamVisible(el) { return !!el && el.offsetParent !== null; }
    function enforceMinJam(jamInput, tanggalId) {
        const tanggalHidden = document.getElementById(tanggalId);
        // Perbandingan string "HH:mm" 24 jam valid karena zero-padded (mis. "08:58" < "13:30").
        function validateJam() {
            const minJam = getMinJam(tanggalHidden?.value || '');
            if (minJam && jamInput.value && jamInput.value < minJam) {
                showJamError(jamInput, 'Jam tidak boleh kurang dari jam sekarang'); return;
            } else { clearJamError(jamInput); }
            if (jamInput.name === 'jam_sampai') {
                const jd = document.querySelector('input[name="jam"]');
                const td = document.getElementById('tanggal'), ts = document.getElementById('tanggal_sampai');
                if (jd && td && ts && td.value === ts.value && jamInput.value && jd.value && jamInput.value <= jd.value)
                    showJamError(jamInput, 'Jam sampai harus lebih besar dari jam dari');
                else clearJamError(jamInput);
            }
        }
        jamValidators[jamInput.name] = validateJam;
        jamInput.addEventListener('blur', validateJam);
        jamInput.addEventListener('change', function() {
            validateJam();
            // Validasi silang langsung: perubahan Jam Dari harus segera memunculkan
            // error "Jam sampai harus lebih besar dari jam dari" tanpa menunggu
            // user menyentuh kolom Jam Sampai.
            if (jamInput.name === 'jam') {
                const js = document.querySelector('input[name="jam_sampai"]');
                if (isJamVisible(js) && js.value) jamValidators['jam_sampai']?.();
            }
        });
        jamInput.addEventListener('input', () => clearJamError(jamInput));
    }
    ['jam','jam_sampai'].forEach(n => {
        const inp = document.querySelector(`input[name="${n}"]`);
        if (inp) { enforceMinJam(inp, n==='jam'?'tanggal':'tanggal_sampai'); }
    });
    // Perubahan tanggal memengaruhi syarat "tanggal sama" pada perbandingan jam,
    // jadi validasi ulang kedua kolom jam setiap tanggal berubah.
    ['tanggal', 'tanggal_sampai'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', function() {
            const jd = document.querySelector('input[name="jam"]');
            const js = document.querySelector('input[name="jam_sampai"]');
            if (isJamVisible(jd) && jd.value) jamValidators['jam']?.();
            if (isJamVisible(js) && js.value) jamValidators['jam_sampai']?.();
        });
    });
});
</script>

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
<?php /**PATH D:\Pemrograman\magang\pengajuan-transportasi-rs\resources\views\user\transport\ambulance_form.blade.php ENDPATH**/ ?>