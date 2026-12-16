<?php

namespace App\Filament\Resources\MessageCEOResource\Pages;

use App\Filament\Resources\MessageCEOResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMessageCEO extends EditRecord
{
    protected static string $resource = MessageCEOResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
