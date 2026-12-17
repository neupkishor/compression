<?php

namespace App\Filament\Resources\CategoryResource\RelationManagers;

use Filament\Actions;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables;

class BlogsRelationManager extends RelationManager
{
    protected static string $relationship = 'blogs';

    protected static ?string $recordTitleAttribute = 'title';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->url(fn ($record) => $record ? route('filament.resources.blogs.edit', ['record' => $record->id])
                        : null
                    ),
            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\DetachAction::make(),
            ]);
    }
}
