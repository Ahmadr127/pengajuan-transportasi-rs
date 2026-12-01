<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        AuditLogger::logModel('created', $model, [], $this->attributes($model), [
            'action' => 'created',
        ]);
    }

    public function updated(Model $model): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if ($changes === []) {
            return;
        }

        $old = [];
        foreach (array_keys($changes) as $key) {
            $old[$key] = $model->getOriginal($key);
        }

        AuditLogger::logModel('updated', $model, $old, $changes, [
            'action' => 'updated',
            'changed_fields' => array_keys($changes),
        ]);
    }

    public function deleted(Model $model): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        AuditLogger::logModel('deleted', $model, $this->attributes($model), [], [
            'action' => 'deleted',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Model $model): array
    {
        $attributes = $model->getAttributes();
        unset($attributes['password'], $attributes['remember_token']);

        return $attributes;
    }
}
