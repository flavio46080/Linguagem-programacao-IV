<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'explicit'         => (bool) $this->is_explict,
            'duration'         => $this->duracao,            // "03:35" (Accessor)
            'duration_seconds' => $this->duration_seconds,
            'track_number'     => $this->track_number,
            'audio_url'        => $this->audio_path
                ? (str_starts_with($this->audio_path, 'http') ? $this->audio_path : asset('storage/' . $this->audio_path))
                : null,
            'album'            => new AlbumResource($this->whenLoaded('album')),
        ];
    }
}