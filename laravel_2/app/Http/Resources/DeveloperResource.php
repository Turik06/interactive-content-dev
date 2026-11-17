<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeveloperResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'country' => $this->country,
            'founded_year' => $this->founded_year,
            'description' => $this->description,
            'games_count' => $this->whenCounted('games'),
            'games' => GameResource::collection($this->whenLoaded('games')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
