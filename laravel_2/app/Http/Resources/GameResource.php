<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'formatted_price' => $this->formatted_price,
            'release_year' => $this->release_year,
            'rating' => (float) $this->rating,
            'is_published' => $this->is_published,
            'status_label' => $this->status_label,
            'created_at' => $this->created_at?->toIso8601String(),
            'developer' => new DeveloperResource($this->whenLoaded('developer')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
