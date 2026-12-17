<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\AboutPageResource\Pages;
use App\Models\AboutPage;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class AboutPageResource extends Resource
{
    protected static ?string $model = AboutPage::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'About Page';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('mission')
                    ->required()
                    ->maxLength(245)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('vision')
                    ->required()
                    ->maxLength(245)
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->required()
                    ->maxLength(850)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mission')
                    ->limit(40),
                TextColumn::make('vision')
                    ->limit(40),
                TextColumn::make('description')
                    ->limit(40),

            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\EditAction::make(),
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
            'index' => Pages\ListAboutPages::route('/'),
            'create' => Pages\CreateAboutPage::route('/create'),
            'edit' => Pages\EditAboutPage::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        if (AboutPage::all()->count() > 0) {
            Notification::make()
                ->title('Cannot Add More Data')
                ->send();

            return false;
        }

        return true;
    }
}
