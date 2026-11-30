<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            // Driver lama bisa saja tidak punya name; ambil dari akun user terkait.
            'name' => self::displayName($this->resource),
            'phone' => $this->phone ?: $this->user?->phone,
            'license_number' => $this->license_number,
            'is_active' => (bool) $this->is_active,
            'user' => $this->whenLoaded('user', fn () => new UserResource($this->user)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Nama driver yang selalu bisa dipakai UI, walau kolom `name` kosong.
     */
    public static function displayName(?\App\Models\Driver $driver): ?string
    {
        if (! $driver) {
            return null;
        }

        if (! blank($driver->name)) {
            return $driver->name;
        }

        $user = $driver->user;
        if (! $user) {
            return null;
        }

        if (! blank($user->full_name)) {
            return $user->full_name;
        }

        $fromParts = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
        if ($fromParts !== '') {
            return $fromParts;
        }

        return $user->name ?? null;
    }
}
