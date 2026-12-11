<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin User */
class MeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status,
            'roles' => $this->getRoleNames()->values()->all(),
            'class_room_id' => $this->class_rooms_id,
            'avatar_url' => $this->avatar ? Storage::disk('public')->url($this->avatar) : null,
            'email_verified' => $this->email_verified_at !== null,
        ];
    }
}
