<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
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
            'position' => $this->position,
            'fb' => $this->fb,
            'linkedin' => $this->linkedin,
            'insta' => $this->insta,
            'tiktok' => $this->tiktok,
            'youtube' => $this->youtube,
            'phone' => $this->phone,
            'image' => $this->getFirstMediaUrl(),
            'pinid' => $this->pinid,
            'mail' => $this->mail,
            'position_order' => $this->position_order,
        ];
    }
}
