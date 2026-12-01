<x-app title="Audit Log — SIPETRANS">
    <div class="container-fluid px-3 pt-4 pb-6">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="fw-bold text-slate-800 mb-0" style="font-size:1.1rem;">Audit Log</h1>
                <p class="text-slate-500 text-xs mt-1 mb-0">Rekam jejak otomatis semua event sistem, termasuk notifikasi FCM</p>
            </div>
        </div>

        <div class="sp-card p-3 mb-3">
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm text-xs"
                           placeholder="Deskripsi, event, user, metadata...">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">Event</label>
                    <select name="event" class="form-select form-select-sm text-xs">
                        <option value="">Semua</option>
                        @foreach($events as $event)
                            <option value="{{ $event }}" @selected(request('event') === $event)>{{ $event }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">User</label>
                    <select name="user_id" class="form-select form-select-sm text-xs">
                        <option value="">Semua</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>
                                {{ $user->username }}{{ $user->full_name ? ' — '.$user->full_name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">Objek</label>
                    <select name="auditable_type" class="form-select form-select-sm text-xs">
                        <option value="">Semua</option>
                        @foreach($auditableTypes as $type)
                            <option value="{{ $type['value'] }}" @selected(request('auditable_type') === $type['value'])>{{ $type['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">Dari</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm text-xs">
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label text-xxs fw-600 text-slate-500 mb-1">Sampai</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm text-xs">
                </div>
                <div class="col-6 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-sp-primary text-xxs w-100">Filter</button>
                </div>
            </form>
            @if(request()->query())
                <div class="mt-2">
                    <a href="{{ route('admin.audit-logs.index') }}" class="text-xxs text-slate-500">Reset filter</a>
                </div>
            @endif
        </div>

        <div class="sp-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sp-table w-100 text-xs">
                    <thead>
                        <tr class="text-start text-xxs fw-600 text-white text-uppercase"
                            style="background: linear-gradient(to right, #007774, #009e9a);">
                            <th class="py-2 px-3">Waktu</th>
                            <th class="py-2 px-3">User</th>
                            <th class="py-2 px-3">Event</th>
                            <th class="py-2 px-3">Objek</th>
                            <th class="py-2 px-3">Deskripsi</th>
                            <th class="py-2 px-3 text-end">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $event = $log->event;
                                $badgeClass = match (true) {
                                    str_starts_with($event, 'fcm.failed'), str_starts_with($event, 'notification.push.failed'), str_starts_with($event, 'auth.failed') => 'bg-red-100 text-red-700',
                                    str_starts_with($event, 'fcm.'), str_starts_with($event, 'notification.') => 'bg-sky-100 text-sky-700',
                                    str_starts_with($event, 'auth.') => 'bg-amber-100 text-amber-700',
                                    str_starts_with($event, 'model.deleted') => 'bg-rose-100 text-rose-700',
                                    str_starts_with($event, 'model.created') => 'bg-emerald-100 text-emerald-700',
                                    str_starts_with($event, 'model.updated') => 'bg-blue-100 text-blue-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <tr class="border-bottom border-slate-100 align-top">
                                <td class="py-2 px-3 text-xxs text-slate-600 whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-2 px-3">
                                    <div class="fw-600 text-slate-800">{{ $log->user_name ?? 'SYSTEM' }}</div>
                                    <div class="text-xxs text-slate-500">{{ $log->user_role ?? '-' }}{{ $log->user_id ? ' · #'.$log->user_id : '' }}</div>
                                </td>
                                <td class="py-2 px-3">
                                    <span class="inline-flex px-2 py-1 rounded text-xxs fw-600 {{ $badgeClass }}">{{ $event }}</span>
                                </td>
                                <td class="py-2 px-3 text-xxs text-slate-600">
                                    @if($log->auditable_type)
                                        {{ class_basename($log->auditable_type) }}{{ $log->auditable_id ? ' #'.$log->auditable_id : '' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-2 px-3 text-slate-700">
                                    <div>{{ $log->description }}</div>
                                    @php $status = data_get($log->metadata, 'status'); @endphp
                                    @if($status)
                                        <div class="text-xxs text-slate-400 mt-1">HTTP {{ $status }} · {{ data_get($log->metadata, 'duration_ms') }} ms</div>
                                    @endif
                                </td>
                                <td class="py-2 px-3 text-end">
                                    <a href="{{ route('admin.audit-logs.show', $log) }}" class="btn btn-sm btn-sp-outline text-xxs">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 px-3 text-center text-slate-400 text-xs">Belum ada audit log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="px-3 py-2 border-top border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app>
