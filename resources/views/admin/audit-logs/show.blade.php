<x-app title="Detail Audit Log — SIPETRANS">
    <div class="container-fluid px-3 pt-4 pb-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="fw-bold text-slate-800 mb-0" style="font-size:1.1rem;">Detail Audit Log</h1>
                <p class="text-slate-500 text-xs mt-1 mb-0">#{{ $auditLog->id }} · {{ $auditLog->event }}</p>
            </div>
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-sp-outline text-xs">Kembali</a>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-5">
                <div class="sp-card p-3 h-100">
                    <h2 class="text-xs fw-bold text-slate-700 mb-3">Informasi</h2>
                    <dl class="mb-0 text-xs">
                        <div class="d-flex justify-content-between py-1 border-bottom border-slate-100">
                            <dt class="text-slate-500 fw-500">Waktu</dt>
                            <dd class="mb-0 text-slate-800">{{ $auditLog->created_at?->format('d/m/Y H:i:s') }}</dd>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-slate-100">
                            <dt class="text-slate-500 fw-500">User</dt>
                            <dd class="mb-0 text-slate-800">{{ $auditLog->user_name ?? 'SYSTEM' }}</dd>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-slate-100">
                            <dt class="text-slate-500 fw-500">Role</dt>
                            <dd class="mb-0 text-slate-800">{{ $auditLog->user_role ?? '-' }}</dd>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-slate-100">
                            <dt class="text-slate-500 fw-500">Event</dt>
                            <dd class="mb-0 text-slate-800"><code class="text-xxs">{{ $auditLog->event }}</code></dd>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-slate-100">
                            <dt class="text-slate-500 fw-500">Objek</dt>
                            <dd class="mb-0 text-slate-800">
                                @if($auditLog->auditable_type)
                                    {{ class_basename($auditLog->auditable_type) }} #{{ $auditLog->auditable_id }}
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div class="py-1">
                            <dt class="text-slate-500 fw-500 mb-1">Deskripsi</dt>
                            <dd class="mb-0 text-slate-800">{{ $auditLog->description }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="sp-card p-3 mb-3">
                    <h2 class="text-xs fw-bold text-slate-700 mb-2">Metadata</h2>
                    <pre class="mb-0 text-xxs bg-slate-50 border border-slate-100 rounded p-2 overflow-auto" style="max-height:260px; white-space:pre-wrap;">{{ json_encode($auditLog->metadata, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="sp-card p-3 h-100">
                    <h2 class="text-xs fw-bold text-slate-700 mb-2">Old Values</h2>
                    <pre class="mb-0 text-xxs bg-slate-50 border border-slate-100 rounded p-2 overflow-auto" style="max-height:320px; white-space:pre-wrap;">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="sp-card p-3 h-100">
                    <h2 class="text-xs fw-bold text-slate-700 mb-2">New Values</h2>
                    <pre class="mb-0 text-xxs bg-slate-50 border border-slate-100 rounded p-2 overflow-auto" style="max-height:320px; white-space:pre-wrap;">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>
    </div>
</x-app>
