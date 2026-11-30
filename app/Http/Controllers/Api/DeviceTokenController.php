<?php

namespace App\Http\Controllers\Api;

use App\Models\DeviceToken;
use Illuminate\Http\Request;

class DeviceTokenController extends BaseApiController
{
    /**
     * Simpan / perbarui FCM registration token milik user yang login.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:512'],
            'platform' => ['nullable', 'string', 'in:android,ios,web'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $device = DeviceToken::updateOrCreate(
            ['token' => $data['token']],
            [
                'user_id' => $request->user()->id,
                'platform' => $data['platform'] ?? null,
                'device_name' => $data['device_name'] ?? null,
                'last_used_at' => now(),
            ],
        );

        return $this->success([
            'id' => $device->id,
            'platform' => $device->platform,
            'device_name' => $device->device_name,
            'last_used_at' => $device->last_used_at?->toIso8601String(),
        ], 'Token perangkat tersimpan.');
    }

    /**
     * Hapus token perangkat. Bila token tidak dikirim, hapus semua token user.
     */
    public function destroy(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'token' => ['nullable', 'string', 'max:512'],
        ]);

        $query = DeviceToken::query()->where('user_id', $request->user()->id);

        if (! empty($data['token'])) {
            $query->where('token', $data['token']);
        }

        $deleted = $query->delete();

        return $this->success(
            ['deleted' => $deleted],
            $deleted > 0 ? 'Token perangkat dihapus.' : 'Tidak ada token perangkat yang dihapus.',
        );
    }
}
