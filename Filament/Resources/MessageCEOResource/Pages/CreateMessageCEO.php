<?php

namespace App\Filament\Resources\MessageCEOResource\Pages;

use App\Filament\Resources\MessageCEOResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMessageCEO extends CreateRecord
{
    protected static string $resource = MessageCEOResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
