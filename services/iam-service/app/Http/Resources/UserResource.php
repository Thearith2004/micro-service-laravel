<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'status'     => $this->status,

            // timestamps
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),

            // optional profile details (if columns exist in users table)
            'phone'      => $this->phone ?? null,
            'avatar_url' => $this->avatar_url
                ? url('storage/' . $this->avatar_url)
                : null,
            'last_login' => $this->last_login_at?->toDateTimeString(),

            // relationships example (if you have them)
            'roles'      => $this->whenLoaded('roles', function () {
                return $this->roles->pluck('name');
            }),
            'permissions' => $this->whenLoaded('permissions', function () {
                return $this->permissions->pluck('name');
            }),
        ];
    }
}
