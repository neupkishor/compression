<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->autofocus()
                    ->required()
                    ->placeholder(__('Name')),
                TextInput::make('username')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->placeholder(__('Username')),
                Select::make('role_id')
                    ->relationship('role', 'name')
                    ->preload()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required()
                    ->hiddenOn('edit'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->conversion('thumb'),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('username')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('role.name')
                    ->label(__('Role'))
                    ->sortable()
                    ->searchable(),

            ])->defaultSort('created_at', 'desc')
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('roles')
                    ->relationship('role', 'name')
                    ->placeholder(__('All roles')),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                //                Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $records = self::getModel()::count();
        if ($records > 0) {
            return (string) $records;
        }

        return null;
    }

    public static function canDelete(User|\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->username == config('app.username');
    }

    public static function canEdit(User|\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->username == config('app.username');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->username == config('app.username');
    }
}
