<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            // 'id' => $this->id,
            'id' => $this->hash,
            'title' => $this->title,
            'content' => $this->content,
            'team_id' => $this->team,
            'team_admin'   => $this->user->name,

            // not really needed
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ];
    }
}
