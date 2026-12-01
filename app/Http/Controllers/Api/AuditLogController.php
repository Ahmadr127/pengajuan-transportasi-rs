<?php

namespace App\Http\Controllers\Api;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = AuditLog::query()->with('user:id,username,first_name,last_name');

        if ($request->filled('event')) {
            $query->where('event', $request->string('event'));
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->string('auditable_type'));
        }
        if ($request->filled('auditable_id')) {
            $query->where('auditable_id', $request->integer('auditable_id'));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }
        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));
            $like = '%'.strtolower($search).'%';
            $query->where(function ($q) use ($like, $search) {
                $q->whereRaw('LOWER(description) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(event) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(user_name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(metadata AS TEXT)) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(new_values AS TEXT)) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(old_values AS TEXT)) LIKE ?', [$like]);
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search)->orWhere('auditable_id', (int) $search);
                }
            });
        }

        $perPage = min(max((int) $request->integer('per_page', 25), 1), 100);
        $logs = $query->latest('created_at')->paginate($perPage);

        $logs->through(fn (AuditLog $log) => $this->transform($log));

        return $this->paginated($logs, $logs->values());
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user:id,username,first_name,last_name');

        return $this->success($this->transform($auditLog));
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(AuditLog $log): array
    {
        return [
            'id' => $log->id,
            'user_id' => $log->user_id,
            'user_name' => $log->user_name,
            'user_role' => $log->user_role,
            'event' => $log->event,
            'auditable_type' => $log->auditable_type,
            'auditable_type_label' => $log->auditable_type ? class_basename($log->auditable_type) : null,
            'auditable_id' => $log->auditable_id,
            'description' => $log->description,
            'old_values' => $log->old_values,
            'new_values' => $log->new_values,
            'metadata' => $log->metadata,
            'created_at' => $log->created_at?->toIso8601String(),
        ];
    }
}
