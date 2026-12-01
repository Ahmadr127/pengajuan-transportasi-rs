<?php

namespace App\Services;

use App\Services\AuditLogger;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Pengirim notifikasi Firebase Cloud Messaging (HTTP v1).
 *
 * Tidak memakai package tambahan: access token dibuat dari service account
 * JSON memakai JWT RS256, lalu ditukar ke OAuth2 Google.
 */
class FirebaseMessagingService
{
    private const OAUTH_SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';

    private const FCM_ENDPOINT = 'https://fcm.googleapis.com/v1/projects/%s/messages:send';

    private array $credentials;

    private string $projectId;

    public function __construct(?string $credentialsPath = null)
    {
        $path = $credentialsPath ?: config('firebase.credentials');

        if (! $path || ! is_file($path)) {
            throw new RuntimeException(
                "File service account Firebase tidak ditemukan: {$path}. ".
                'Letakkan di storage/app/firebase-auth.json atau atur FIREBASE_CREDENTIALS di .env.'
            );
        }

        $json = json_decode((string) file_get_contents($path), true);

        if (! is_array($json)) {
            throw new RuntimeException("File service account Firebase bukan JSON yang valid: {$path}");
        }

        foreach (['project_id', 'client_email', 'private_key', 'token_uri'] as $key) {
            if (empty($json[$key])) {
                throw new RuntimeException("File service account Firebase tidak memiliki field '{$key}'.");
            }
        }

        $this->credentials = $json;
        $this->projectId = $json['project_id'];
    }

    public function projectId(): string
    {
        return $this->projectId;
    }

    /**
     * Kirim notifikasi ke satu registration token perangkat.
     *
     * @param  array<string, string>  $data
     * @return array<string, mixed> Response FCM
     */
    public function sendToToken(
        string $token,
        string $title,
        string $body,
        array $data = [],
        bool $validateOnly = false,
        ?string $channelId = null,
    ): array {
        return $this->sendMessage(
            $this->buildMessage(
                target: ['token' => $token],
                title: $title,
                body: $body,
                data: $data,
                channelId: $channelId,
            ),
            $validateOnly,
        );
    }

    /**
     * Kirim notifikasi ke sebuah topic.
     *
     * @param  array<string, string>  $data
     * @return array<string, mixed> Response FCM
     */
    public function sendToTopic(
        string $topic,
        string $title,
        string $body,
        array $data = [],
        bool $validateOnly = false,
        ?string $channelId = null,
    ): array {
        return $this->sendMessage(
            $this->buildMessage(
                target: ['topic' => trim($topic, '/')],
                title: $title,
                body: $body,
                data: $data,
                channelId: $channelId,
            ),
            $validateOnly,
        );
    }

    /**
     * @param  array<string, string>  $target
     * @param  array<string, string>  $data
     * @return array<string, mixed>
     */
    private function buildMessage(
        array $target,
        string $title,
        string $body,
        array $data,
        ?string $channelId,
    ): array {
        $message = $target + [
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ];

        if ($data !== []) {
            $message['data'] = array_map(static fn ($value) => (string) $value, $data);
        }

        if ($channelId !== null && $channelId !== '') {
            $message['android'] = [
                'notification' => [
                    'channel_id' => $channelId,
                ],
            ];
        }

        return $message;
    }

    /**
     * @param  array<string, mixed>  $message
     * @return array<string, mixed>
     */
    private function sendMessage(array $message, bool $validateOnly): array
    {
        $payload = array_filter([
            'message' => $message,
            'validate_only' => $validateOnly ?: null,
        ], static fn ($value) => $value !== null);

        $startedAt = microtime(true);

        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post(sprintf(self::FCM_ENDPOINT, $this->projectId), $payload);

            $durationMs = round((microtime(true) - $startedAt) * 1000, 2);

            if ($response->failed()) {
                $error = $this->errorMessage($response->json(), $response->status());
                AuditLogger::log(
                    event: 'fcm.failed',
                    description: 'FCM gagal dikirim',
                    metadata: [
                        'project_id' => $this->projectId,
                        'target' => $this->safeTarget($message),
                        'validate_only' => $validateOnly,
                        'status' => $response->status(),
                        'duration_ms' => $durationMs,
                        'error' => $error,
                        'response' => $response->json(),
                        'notification' => $message['notification'] ?? null,
                        'data' => $message['data'] ?? null,
                    ],
                );

                throw new RuntimeException($error);
            }

            $body = $response->json() ?? [];
            AuditLogger::log(
                event: 'fcm.sent',
                description: 'FCM terkirim',
                metadata: [
                    'project_id' => $this->projectId,
                    'target' => $this->safeTarget($message),
                    'validate_only' => $validateOnly,
                    'status' => $response->status(),
                    'duration_ms' => $durationMs,
                    'message_name' => $body['name'] ?? null,
                    'response' => $body,
                    'notification' => $message['notification'] ?? null,
                    'data' => $message['data'] ?? null,
                ],
            );

            return $body;
        } catch (RuntimeException $e) {
            throw $e;
        } catch (\Throwable $e) {
            AuditLogger::log(
                event: 'fcm.failed',
                description: 'FCM exception: '.$e->getMessage(),
                metadata: [
                    'project_id' => $this->projectId,
                    'target' => $this->safeTarget($message),
                    'validate_only' => $validateOnly,
                    'error' => $e->getMessage(),
                    'notification' => $message['notification'] ?? null,
                    'data' => $message['data'] ?? null,
                ],
            );

            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $message
     * @return array<string, mixed>
     */
    private function safeTarget(array $message): array
    {
        if (isset($message['token'])) {
            $token = (string) $message['token'];

            return [
                'type' => 'token',
                'token_preview' => substr($token, 0, 12).'...'.substr($token, -8),
                'token_hash' => hash('sha256', $token),
            ];
        }

        if (isset($message['topic'])) {
            return ['type' => 'topic', 'topic' => $message['topic']];
        }

        return ['type' => 'unknown'];
    }

    /**
     * Ambil OAuth2 access token dari service account (di-cache ±50 menit).
     */
    private function accessToken(): string
    {
        return Cache::remember(
            'fcm_access_token:'.$this->projectId,
            now()->addMinutes(50),
            fn () => $this->requestAccessToken(),
        );
    }

    private function requestAccessToken(): string
    {
        $now = time();

        $header = $this->base64UrlEncode(json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));

        $claims = $this->base64UrlEncode(json_encode([
            'iss' => $this->credentials['client_email'],
            'scope' => self::OAUTH_SCOPE,
            'aud' => $this->credentials['token_uri'],
            'iat' => $now,
            'exp' => $now + 3600,
        ], JSON_THROW_ON_ERROR));

        $unsigned = $header.'.'.$claims;
        $signature = '';

        $privateKey = openssl_pkey_get_private($this->credentials['private_key']);

        if ($privateKey === false) {
            throw new RuntimeException('Private key pada file service account Firebase tidak valid.');
        }

        if (! openssl_sign($unsigned, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Gagal menandatangani JWT untuk Firebase: '.openssl_error_string());
        }

        $jwt = $unsigned.'.'.$this->base64UrlEncode($signature);

        $response = Http::asForm()
            ->acceptJson()
            ->timeout(30)
            ->post($this->credentials['token_uri'], [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

        if ($response->failed() || empty($response->json('access_token'))) {
            $error = $response->json('error_description') ?? $response->json('error') ?? $response->body();
            throw new RuntimeException("Gagal mendapatkan access token Google OAuth2 (HTTP {$response->status()}): {$error}");
        }

        return $response->json('access_token');
    }

    /**
     * Terjemahkan error FCM menjadi pesan yang lebih mudah dipahami.
     */
    private function errorMessage(?array $error, int $status): string
    {
        $message = $error['error']['message'] ?? json_encode($error) ?? 'Unknown error';
        $errorCode = collect($error['error']['details'] ?? [])
            ->pluck('errorCode')
            ->filter()
            ->first();

        $hint = match ($errorCode) {
            'UNREGISTERED' => 'Token tidak lagi terdaftar (app di-uninstall / token kedaluwarsa).',
            'INVALID_ARGUMENT' => 'Token atau format pesan tidak valid. Periksa kembali registration token.',
            'SENDER_ID_MISMATCH' => 'Token milik Firebase project lain. Pastikan token berasal dari project '.$this->projectId.'.',
            'THIRD_PARTY_AUTH_ERROR' => 'APNs/Web Push credential belum dikonfigurasi di Firebase.',
            'QUOTA_EXCEEDED' => 'Kuota pengiriman FCM terlampaui.',
            'UNAVAILABLE' => 'Layanan FCM sedang tidak tersedia, coba lagi.',
            default => null,
        };

        return "FCM gagal (HTTP {$status}".($errorCode ? ", {$errorCode}" : '')."): {$message}".
            ($hint ? ' — '.$hint : '');
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
