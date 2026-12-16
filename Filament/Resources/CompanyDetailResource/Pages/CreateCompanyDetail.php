<?php

namespace App\Filament\Resources\CompanyDetailResource\Pages;

use App\Filament\Resources\CompanyDetailResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompanyDetail extends CreateRecord
{
    protected static string $resource = CompanyDetailResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
