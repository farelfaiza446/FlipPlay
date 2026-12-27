<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 * 
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'pivot' => $this->whenPivotLoaded('media_user', function () {
                return [
                    'status' => $this->pivot->getAttribute('status'),
                    'notes' => $this->pivot->getAttribute('notes'),
                    'added_at' => $this->pivot->getAttribute('created_at'),
                ];
            }),
            'media' => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
