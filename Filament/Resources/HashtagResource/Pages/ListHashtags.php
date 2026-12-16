<?php

namespace App\Filament\Resources\HashtagResource\Pages;

use App\Filament\Resources\HashtagResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHashtags extends ListRecords
{
    protected static string $resource = HashtagResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->successNotificationTitle('Hashtag Added')
                ->mutateFormDataUsing(function (array $data): array {
                    $data['user_id'] = auth()->id();

                    return $data;
                }),
        ];
    }
}
