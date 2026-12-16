<?php

namespace App\Filament\Resources\HashtagResource\Pages;

use App\Filament\Resources\HashtagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHashtag extends CreateRecord
{
    protected static string $resource = HashtagResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    //REDIRECT
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
