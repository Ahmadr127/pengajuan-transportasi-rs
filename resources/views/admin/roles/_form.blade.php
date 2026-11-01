@php
    $role = $role ?? null;
    $rolePermissions = $rolePermissions ?? [];
    $editing = $role !== null;
    $action = $editing ? route('admin.roles.update', $role) : route('admin.roles.store');
    $selected = old('permissions', $rolePermissions);
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label text-xxs fw-600 text-slate-600">Kode Role *</label>
            <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required
                   class="form-control form-control-sm @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback text-xxs">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label text-xxs fw-600 text-slate-600">Label *</label>
            <input type="text" name="label" value="{{ old('label', $role->label ?? '') }}" required
                   class="form-control form-control-sm @error('label') is-invalid @enderror">
            @error('label')<div class="invalid-feedback text-xxs">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label text-xxs fw-600 text-slate-600">Deskripsi</label>
            <input type="text" name="description" value="{{ old('description', $role->description ?? '') }}"
                   class="form-control form-control-sm">
        </div>
    </div>

    <div class="border-top border-slate-100 pt-3" x-data="{ search: '' }">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="fw-600 text-xs text-slate-700">
                Permission
                <span class="text-xxs text-slate-500">
                    (<span id="permSelectedCount">0</span>/<span id="permTotalCount">0</span>)
                </span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" class="form-control form-control-sm" style="width:14rem;" placeholder="Cari permission..."
                       x-model="search" @input="filterPermissions(search)">
                <button type="button" class="btn btn-sm btn-sp-outline text-xxs" onclick="toggleAllPermissions(true)">Pilih semua</button>
                <button type="button" class="btn btn-sm btn-sp-outline text-xxs" onclick="toggleAllPermissions(false)">Kosongkan</button>
            </div>
        </div>

        <div class="row g-3">
            @foreach($permissions as $group => $items)
                <div class="col-md-6" data-group="{{ $group }}">
                    <div class="sp-card p-3 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="text-xxs fw-bold text-uppercase" style="color:#007774;">{{ $group }}</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-xxs text-slate-500 perm-group-count">0/{{ count($items) }}</span>
                                <button type="button" class="btn btn-sm btn-sp-outline text-xxs py-0 px-1"
                                        onclick="toggleGroupPermissions('{{ $group }}', true)">All</button>
                                <button type="button" class="btn btn-sm btn-sp-outline text-xxs py-0 px-1"
                                        onclick="toggleGroupPermissions('{{ $group }}', false)">None</button>
                            </div>
                        </div>
                        @foreach($items as $permission)
                            <div class="form-check mb-1 perm-item" data-group="{{ $group }}">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                       id="perm_{{ $permission->id }}" class="form-check-input perm-check"
                                       @checked(in_array($permission->id, (array) $selected))>
                                <label for="perm_{{ $permission->id }}" class="form-check-label text-xs text-slate-700">
                                    {{ $permission->label }}
                                    <code class="text-xxs text-slate-400">{{ $permission->name }}</code>
                                    @if($permission->description)
                                        <span class="text-xxs text-slate-400">— {{ $permission->description }}</span>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function filterPermissions(query) {
            const q = (query || '').toLowerCase().trim();
            document.querySelectorAll('.perm-item').forEach(function (el) {
                const text = el.textContent.toLowerCase();
                el.style.display = text.includes(q) ? '' : 'none';
            });
        }

        function toggleAllPermissions(state) {
            document.querySelectorAll('.perm-check').forEach(function (c) { c.checked = state; });
            updatePermissionCounts();
        }

        function toggleGroupPermissions(group, state) {
            document.querySelectorAll('[data-group="' + group + '"] .perm-check').forEach(function (c) { c.checked = state; });
            updatePermissionCounts();
        }

        function updatePermissionCounts() {
            const total = document.querySelectorAll('.perm-check').length;
            const selected = document.querySelectorAll('.perm-check:checked').length;
            const totalEl = document.getElementById('permTotalCount');
            const selectedEl = document.getElementById('permSelectedCount');
            if (totalEl) totalEl.textContent = total;
            if (selectedEl) selectedEl.textContent = selected;

            document.querySelectorAll('[data-group]').forEach(function (groupEl) {
                const checks = groupEl.querySelectorAll('.perm-check');
                const selectedInGroup = groupEl.querySelectorAll('.perm-check:checked').length;
                const countEl = groupEl.querySelector('.perm-group-count');
                if (countEl) countEl.textContent = selectedInGroup + '/' + checks.length;
            });
        }

        document.addEventListener('change', function (event) {
            if (event.target && event.target.classList && event.target.classList.contains('perm-check')) {
                updatePermissionCounts();
            }
        });

        document.addEventListener('DOMContentLoaded', updatePermissionCounts);
        updatePermissionCounts();
    </script>

    <div class="d-flex align-items-center gap-2 pt-3 mt-3 border-top border-slate-100">
        <button type="submit" class="btn btn-sp-primary text-xs fw-600">Simpan</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-sp-outline text-xs fw-600">Batal</a>
    </div>
</form>
