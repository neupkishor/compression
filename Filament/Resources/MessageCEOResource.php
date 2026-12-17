<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\MessageCEOResource\Pages;
use App\Models\MessageCeo;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class MessageCEOResource extends Resource
{
    protected static ?string $model = MessageCeo::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->autofocus()
                    ->required()
                    ->placeholder(__('Name')),

                //Spatie
                SpatieMediaLibraryFileUpload::make('image')
                    ->required()
                    ->image(),

                Textarea::make('description')
                    ->label(__('Description'))
                    ->required()
                    ->columnSpanFull()
                    ->placeholder(__('Description')),
                TextInput::make('fb')
                    ->placeholder(__('https://www.facebook.com/balenOfficial/')),

                TextInput::make('linkedin')
                    ->placeholder(__('https://www.linkedin.com/in/balenshah')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('fb')
                    ->icon('heroicon-o-link')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('linkedin')
                    ->icon('heroicon-o-link')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMessageCEOS::route('/'),
            'create' => Pages\CreateMessageCEO::route('/create'),
            'edit' => Pages\EditMessageCEO::route('/{record}/edit'),
        ];
    }
}
