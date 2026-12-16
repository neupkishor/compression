<?php

namespace App\Filament\Resources\PropertyRequestResource\Pages;

use App\Filament\Resources\PropertyRequestResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPropertyRequests extends ListRecords
{
    protected static string $resource = PropertyRequestResource::class;

    protected function getActions(): array
    {
        return [
            //            Actions\CreateAction::make(),
        ];
    }
}
