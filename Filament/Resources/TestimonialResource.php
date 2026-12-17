<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('author')->required(),
                Forms\Components\TextInput::make('working_post')->required(),
                SpatieMediaLibraryFileUpload::make('author_image')
                    ->required()
                    ->image()
                    ->conversion('thumb')
                    ->responsiveImages(),
                Forms\Components\RichEditor::make('review')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('author_image')
                    ->conversion('thumb'),
                TextColumn::make('author')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('review')
                    ->searchable()
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('working_post')
                    ->limit(50),

            ])->defaultSort('created_at', 'desc')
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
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
