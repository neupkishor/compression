<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Blade;

class AchievementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'title' => $this->title,
            'icon' => $this->renderIcon($this->icon),
            'count' => $this->count,
        ];
    }

    public function renderIcon($icon)
    {
        if (str_starts_with($icon, 'heroicon-')) {
            $iconName = substr($icon, strlen('heroicon-'));
            $icon = Blade::render('<x-heroicon-'.$iconName.' class="rendered-icon"/>');
        } elseif (str_starts_with($icon, 'fas-')) {
            $iconName = substr($icon, strlen('fas-'));
            $icon = Blade::render('<x-fas-'.$iconName.' class="rendered-icon"/>');
        }

        return $icon;
    }
}
