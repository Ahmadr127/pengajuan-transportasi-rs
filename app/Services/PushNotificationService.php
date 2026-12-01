<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\User;
use App\Notifications\AppDatabaseNotification;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pengiriman push notification ke semua perangkat milik user.
 *
 * Pengiriman dilakukan sinkron (tanpa queue) agar langsung jalan tanpa worker.
 * Kegagalan FCM tidak boleh menggagalkan transaksi bisnis pemanggil.
 */
class PushNotificationService
{
    public const CHANNEL_ID = 'sipetrans_default';

    public function __construct(private readonly FirebaseMessagingService $fcm) {}

    /**
     * @param  array<string, string|int|float|null>  $data
     */
    public function toUser(?User $user, string $title, string $body, array $data = []): void
    {
        if (! $user) {
            return;
        }

        $this->toUsers([$user], $title, $body, $data);
    }

    /**
     * @param  iterable<User>  $users
     * @param  array<string, string|int|float|null>  $data
     */
    public function toUsers(iterable $users, string $title, string $body, array $data = []): void
    {
        $uniqueUsers = collect($users)
            ->filter()
            ->unique(fn (User $user) => $user->id)
            ->values();

        $userIds = $uniqueUsers->pluck('id')->filter()->values();

        if ($userIds->isEmpty()) {
            return;
        }

        $normalizedData = $this->normalizeData($data);

        foreach ($uniqueUsers as $user) {
            try {
                $user->notify(new AppDatabaseNotification($title, $this->truncate($body, 240), $normalizedData));
            } catch (Throwable $e) {
                Log::warning('Gagal menyimpan notifikasi database.', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $devices = DeviceToken::query()
            ->whereIn('user_id', $userIds)
            ->get();

        foreach ($devices as $device) {
            try {
                $response = $this->fcm->sendToToken(
                    $device->token,
                    $title,
                    $this->truncate($body, 240),
                    $this->normalizeData($data),
                    false,
                    self::CHANNEL_ID,
                );

                $device->forceFill(['last_used_at' => now()])->save();
                AuditLogger::log(
                    event: 'notification.push.sent',
                    description: "Push terkirim ke user #{$device->user_id}",
                    auditable: $device,
                    metadata: [
                        'device_token_id' => $device->id,
                        'target_user_id' => $device->user_id,
                        'platform' => $device->platform,
                        'title' => $title,
                        'body' => $this->truncate($body, 240),
                        'data' => $normalizedData,
                        'fcm_name' => $response['name'] ?? null,
                    ],
                );
            } catch (Throwable $e) {
                Log::warning('Pengiriman push FCM gagal.', [
                    'device_token_id' => $device->id,
                    'user_id' => $device->user_id,
                    'error' => $e->getMessage(),
                ]);
                AuditLogger::log(
                    event: 'notification.push.failed',
                    description: "Push gagal ke user #{$device->user_id}",
                    auditable: $device,
                    metadata: [
                        'device_token_id' => $device->id,
                        'target_user_id' => $device->user_id,
                        'platform' => $device->platform,
                        'title' => $title,
                        'body' => $this->truncate($body, 240),
                        'data' => $normalizedData,
                        'error' => $e->getMessage(),
                    ],
                );

                // Token sudah tidak terdaftar (app di-uninstall / token kedaluwarsa).
                if (str_contains($e->getMessage(), 'UNREGISTERED')) {
                    $device->delete();
                }
            }
        }
    }

    /**
     * @param  array<string, string|int|float|null>  $data
     */
    public function toAdmins(string $title, string $body, array $data = []): void
    {
        $admins = User::query()
            ->withPermission('transport.request.update')
            ->get();

        $this->toUsers($admins, $title, $body, $data);
    }

    /**
     * FCM mensyaratkan semua nilai data berupa string.
     *
     * @param  array<string, string|int|float|null>  $data
     * @return array<string, string>
     */
    private function normalizeData(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            if ($value === null) {
                continue;
            }

            $normalized[(string) $key] = (string) $value;
        }

        return $normalized;
    }

    private function truncate(string $value, int $length): string
    {
        return mb_strlen($value) > $length
            ? mb_substr($value, 0, $length - 1).'…'
            : $value;
    }
}
