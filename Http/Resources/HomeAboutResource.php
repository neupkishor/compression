<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HomeAboutResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): ?array
    {
        // Check if the object is null
        if ($this->resource === null) {
            return null;
        }

        // Access the property if it exists
        $title = $this->resource->title ?? null;

        return [
            'title' => $title,
            'description' => $this->description,
            'image' => $this->getFirstMediaUrl(),
        ];
    }
}
