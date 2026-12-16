<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class FacilityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {

        return [
            'name' => $this->name,
            'icon' => $this->renderIcon($this->icon),
        ];
    }

    public function renderIcon($icon)
    {
        return asset('storage/' . $icon);
    }
}
