<?php

namespace App\Filament\Resources\PropertyRequestResource\Pages;

use App\Filament\Resources\PropertyRequestResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPropertyRequest extends EditRecord
{
    protected static string $resource = PropertyRequestResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
