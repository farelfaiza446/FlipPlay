<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin \App\Models\Media
 * 
 * @property \Illuminate\Database\Eloquent\Relations\Pivot $pivot
 */
class MediaResource extends JsonResource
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
            'title' => $this->title,
            'type' => $this->type,
            'vibe' => $this->vibe,
            'rating' => $this->rating !== null ? (float) $this->rating : null,
            'synopsis' => $this->synopsis,
            'release_year' => $this->release_year,
            'cover_url' => $this->cover_path
                ? Storage::disk('public')->url($this->cover_path)
                : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'pivot' => $this->whenPivotLoaded('media_user', function () {
                return [
                    'status' => $this->pivot->getAttribute('status'),
                    'notes' => $this->pivot->getAttribute('notes'),
                    'added_at' => $this->pivot->getAttribute('created_at'),
                ];
            }),
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
