<?php

namespace App\Filament\Resources\MessageCEOResource\Pages;

use App\Filament\Resources\MessageCEOResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMessageCEOS extends ListRecords
{
    protected static string $resource = MessageCEOResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
