<?php

namespace App\Http\Middleware;

use App\Services\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);
        $response = $next($request);

        try {
            if (! $this->shouldSkip($request, $response)) {
                AuditLogger::log(
                    event: 'http.request',
                    description: sprintf('%s %s [%s]', $request->method(), $request->path(), $response->getStatusCode()),
                    metadata: [
                        'status' => $response->getStatusCode(),
                        'duration_ms' => round((microtime(true) - $start) * 1000, 2),
                        'request_id' => $request->headers->get('X-Request-Id'),
                        'query' => $request->query(),
                        'input' => $this->input($request),
                    ],
                );
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function shouldSkip(Request $request, Response $response): bool
    {
        $path = $request->path();

        // Hindari noise/rekursi dari polling audit log sendiri dan aset.
        if (str_starts_with($path, 'admin/audit-logs')) {
            return true;
        }
        if (str_starts_with($path, 'api/audit-logs')) {
            return true;
        }
        if ($request->is('up', '_debugbar/*', 'sanctum/csrf-cookie')) {
            return true;
        }

        return false;
    }

    /**
     * @return array<string, mixed>
     */
    private function input(Request $request): array
    {
        $input = $request->except(['password', 'password_confirmation', 'current_password', 'new_password', 'token', '_token']);

        // Hindari menyimpan file upload mentah.
        foreach ($request->allFiles() as $key => $file) {
            $input[$key] = '[FILE]';
        }

        return $input;
    }

    private function durationMs(Request $request): ?float
    {
        $start = defined('LARAVEL_START') ? LARAVEL_START : null;

        return $start ? round((microtime(true) - $start) * 1000, 2) : null;
    }
}
