<?php

namespace App\Filament\Resources\HashtagResource\Pages;

use App\Filament\Resources\HashtagResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHashtag extends EditRecord
{
    protected static string $resource = HashtagResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    //REDIRECT
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
