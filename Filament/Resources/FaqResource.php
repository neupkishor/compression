<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\FaqResource\Pages;
use App\Models\FAQ;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class FaqResource extends Resource
{
    protected static ?string $model = FAQ::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    protected static ?string $navigationLabel = 'FAQs';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Textarea::make('question')
                    ->rows(2)
                    ->columnSpanFull()
                    ->required()
                    ->label('FAQ - Question'),

                Textarea::make('answer')
                    ->rows(2)
                    ->columnSpanFull()
                    ->required()
                    ->label('FAQ -  Answer'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('answer')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

            ])->defaultSort('created_at', 'desc')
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
            'index' => Pages\ListFaqs::route('/'),
            //            MODAL
            //            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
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
}
