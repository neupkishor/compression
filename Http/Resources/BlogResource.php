<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'body' => $this->body,
            'slug' => $this->slug,
            'author' => new UserResource($this->whenLoaded('user')),
            'hashtags' => HashtagResource::collection($this->whenLoaded('hashtags')),
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'views' => $this->views,
            'likes' => $this->likes,
            'banner' => $this->getFirstMediaUrl(),
            'created_at' => $this->created_at->format('F jS Y'),
            'created_at_human' => $this->created_at->diffForHumans(),
        ];
    }
}
