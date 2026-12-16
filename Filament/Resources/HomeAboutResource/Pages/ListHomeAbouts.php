<?php

namespace App\Filament\Resources\HomeAboutResource\Pages;

use App\Filament\Resources\HomeAboutResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHomeAbouts extends ListRecords
{
    protected static string $resource = HomeAboutResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
