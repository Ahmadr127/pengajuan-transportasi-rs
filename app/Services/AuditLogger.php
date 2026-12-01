<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AuditLogger
{
    /**
     * Field yang tidak boleh disimpan mentah di audit log.
     *
     * @var array<int, string>
     */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
        'token',
        'fcm_token',
        'remember_token',
        'authorization',
        'cookie',
        'secret',
        'private_key',
        'access_token',
        'refresh_token',
    ];

    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     * @param  array<string, mixed>  $metadata
     */
    public static function log(
        string $event,
        ?string $description = null,
        ?Model $auditable = null,
        array $oldValues = [],
        array $newValues = [],
        array $metadata = [],
        ?User $actor = null,
    ): ?AuditLog {
        try {
            $request = app()->bound('request') ? request() : null;
            $actor = $actor ?: self::resolveActor($request);

            $payload = [
                'user_id' => $actor?->id,
                'user_name' => self::actorName($actor),
                'user_role' => $actor?->primaryRole()?->name,
                'event' => $event,
                'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
                'auditable_id' => $auditable?->getKey(),
                'description' => $description ?: $event,
                'old_values' => self::sanitize($oldValues),
                'new_values' => self::sanitize($newValues),
                'metadata' => self::sanitize(array_merge(self::requestMetadata($request), $metadata)),
                'created_at' => now(),
            ];

            return AuditLog::query()->create($payload);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    public static function logModel(string $event, Model $model, array $oldValues = [], array $newValues = [], array $metadata = []): ?AuditLog
    {
        if ($model instanceof AuditLog) {
            return null;
        }

        $label = class_basename($model);
        $key = $model->getKey();
        $description = "{$label} {$event}".($key !== null ? " #{$key}" : '');

        return self::log(
            event: "model.{$event}",
            description: $description,
            auditable: $model,
            oldValues: $oldValues,
            newValues: $newValues,
            metadata: $metadata,
        );
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    public static function sanitize(array $values): array
    {
        $clean = [];

        foreach ($values as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (self::isSensitiveKey($normalizedKey)) {
                $clean[$key] = '[FILTERED]';

                continue;
            }

            if ($value instanceof Model) {
                $clean[$key] = [
                    'type' => $value->getMorphClass(),
                    'id' => $value->getKey(),
                ];

                continue;
            }

            if (is_array($value)) {
                $clean[$key] = self::sanitize($value);

                continue;
            }

            if (is_object($value)) {
                if (method_exists($value, '__toString')) {
                    $clean[$key] = (string) $value;
                } else {
                    $clean[$key] = '[OBJECT '.get_class($value).']';
                }

                continue;
            }

            if (is_string($value) && mb_strlen($value) > 2000) {
                $clean[$key] = mb_substr($value, 0, 2000).'…[TRUNCATED]';

                continue;
            }

            $clean[$key] = $value;
        }

        return $clean;
    }

    private static function isSensitiveKey(string $key): bool
    {
        foreach (self::SENSITIVE_KEYS as $sensitive) {
            if ($key === $sensitive || str_contains($key, $sensitive)) {
                return true;
            }
        }

        return false;
    }

    private static function resolveActor(?Request $request): ?User
    {
        $user = $request?->user();
        if ($user instanceof User) {
            return $user;
        }

        $authUser = Auth::user();

        return $authUser instanceof User ? $authUser : null;
    }

    private static function actorName(?User $user): ?string
    {
        if (! $user) {
            return app()->runningInConsole() ? 'SYSTEM' : 'GUEST';
        }

        return $user->full_name ?: $user->username ?: $user->name ?: 'User #'.$user->id;
    }

    /**
     * @return array<string, mixed>
     */
    private static function requestMetadata(?Request $request): array
    {
        if (! $request) {
            return [
                'channel' => app()->runningInConsole() ? 'console' : 'system',
            ];
        }

        $route = $request->route();

        return [
            'channel' => $request->expectsJson() || $request->is('api/*') ? 'api' : 'web',
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'route' => $route?->getName(),
            'route_action' => $route?->getActionName(),
        ];
    }
}
