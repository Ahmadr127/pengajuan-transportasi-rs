<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);

        $logs = $query->latest('created_at')->paginate(25)->withQueryString();
        $events = AuditLog::query()->select('event')->distinct()->orderBy('event')->pluck('event');
        $users = User::query()->orderBy('username')->get(['id', 'username', 'first_name', 'last_name']);
        $auditableTypes = AuditLog::query()
            ->whereNotNull('auditable_type')
            ->select('auditable_type')
            ->distinct()
            ->orderBy('auditable_type')
            ->pluck('auditable_type')
            ->map(fn ($type) => [
                'value' => $type,
                'label' => class_basename($type),
            ]);

        return view('admin.audit-logs.index', compact('logs', 'events', 'users', 'auditableTypes'));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user');

        return view('admin.audit-logs.show', compact('auditLog'));
    }

    private function filteredQuery(Request $request)
    {
        $query = AuditLog::query()->with('user');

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
                    ->orWhereRaw('LOWER(user_role) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(metadata AS TEXT)) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(new_values AS TEXT)) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(CAST(old_values AS TEXT)) LIKE ?', [$like]);

                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search)
                        ->orWhere('auditable_id', (int) $search);
                }
            });
        }

        return $query;
    }
}
