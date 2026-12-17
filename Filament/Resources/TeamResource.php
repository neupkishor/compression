<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\TeamResource\Pages;
use App\Models\Team;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->autofocus()
                    ->required()
                    ->placeholder(__('Balen Shah'))
                    ->maxLength(255),

                SpatieMediaLibraryFileUpload::make('image')
                    ->required()
                    ->image(),

                TextInput::make('position')
                    ->required()
                    ->placeholder(__('Mayor')),

                TextInput::make('fb')
                    ->placeholder(__('https://www.facebook.com/balenOfficial/')),

                TextInput::make('linkedin')
                    ->placeholder(__('https://www.linkedin.com/in/balenshah')),

                TextInput::make('insta')
                    ->placeholder(__('https://www.instagram.com/balenshah/')),

                TextInput::make('tiktok')
                    ->placeholder(__('https://www.tiktok.com/@propertyinnepal')),

                TextInput::make('youtube')
                    ->placeholder(__('https://www.youtube.com/@propertyinnepal')),

                TextInput::make('pinid')
                    ->label('PIN ID')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Enter PIN ID'),

                TextInput::make('phone')
                    ->label('Phone')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Enter phone number'),

                TextInput::make('mail')
                    ->label('Email')
                    ->required()
                    ->email()
                    ->maxLength(255)
                    ->placeholder('Enter email address'),

                TextInput::make('position_order')
                    ->label('Position Order')
                    ->required()
                    ->default(0)
                    ->placeholder('Enter position order'),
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
                TextColumn::make('position')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('fb')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('linkedin')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('insta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tiktok')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('youtube')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('pinid')
                    ->label('PIN ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('mail')
                    ->label('Email')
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
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
        ];
    }
}
