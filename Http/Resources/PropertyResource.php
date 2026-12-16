<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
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
            'slug' => $this->slug,
            'code' => $this->code,
            'type' => $this->type,
            'for' => $this->for,
            'name' => $this->name,
            'area' => $this->area,
            'location' => $this->location,
            'city' => config('cities')[$this->city],
            'price' => $this->price,
            'views' => $this->views,
            'description' => $this->description,
            'youtube_link' => $this->youtube_link,
            'tiktok_link' => $this->tiktok_link,
            'is_featured' => $this->is_featured,
            'is_premium' => $this->is_premium,
            'features' => $this->features,
            'facilities' => FacilityResource::collection($this->whenLoaded('facilities')),
            'created_at' => $this->created_at->format('F jS Y'),
            'created_at_human' => $this->created_at->diffForHumans(),
            'images' => $this->getMedia()->pluck('original_url'),
            'on_calling' => $this->on_calling,
            'team' => $this->team,
            'team_image' => $this->team ? $this->team->getMedia()->first()->original_url : null,
        ];
    }
}
