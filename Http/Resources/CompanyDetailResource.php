<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'logo' => $this->getFirstMediaUrl(),
            'slogan' => $this->slogan,
            'youtube' => $this->youtube,
            'facebook' => $this->facebook,
            'website' => $this->website,
            'twitter' => $this->twitter,
            'tiktok' => $this->tiktok,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'whatsapp' => $this->whatsapp,
            'address' => $this->address,
            'contact' => $this->contact,
            'email' => $this->email,
            'total_clients' => $this->total_clients,
        ];
    }
}
