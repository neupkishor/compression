<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\PropertyRequestResource\Pages;
use App\Models\PropertyRequest;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class PropertyRequestResource extends Resource
{
    protected static ?string $model = PropertyRequest::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static string|\UnitEnum|null $navigationGroup = 'Customers';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(1)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->tel()
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Grid::make(5)
                            ->schema([
                                TextInput::make('request_type')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('property_type')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('urgent')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('location')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('city')
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Grid::make(4)
                            ->schema([
                                TextInput::make('car_parking_space')
                                    ->numeric(),
                                TextInput::make('no_of_bedrooms')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('property_size')
                                    ->numeric()
                                    ->suffix('square feet')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('price')->mask(fn (TextInput\Mask $mask) => $mask->money(prefix: 'NRs', thousandsSeparator: ',', decimalPlaces: 2)),
                                RichEditor::make('description')
                                    ->columnSpanFull()
                                    ->maxLength(65535),
                            ]),
                    ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->toggleable(),
                TextColumn::make('phone')
                    ->toggleable(),
                TextColumn::make('request_type')
                    ->toggleable(),
                TextColumn::make('property_type')
                    ->toggleable(),
                TextColumn::make('urgent')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('location')
                    ->toggleable(),
                TextColumn::make('city')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('price')
                    ->toggleable()
                    ->prefix('NPR. ')
                    ->formatStateUsing(function ($state) {
                        return formatPrice($state);
                    }),
                TextColumn::make('car_parking_space')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('no_of_bedrooms')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('property_size')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->toggleable(isToggledHiddenByDefault: true),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                //                Actions\EditAction::make(),
                Actions\ViewAction::make(),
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
            'index' => Pages\ListPropertyRequests::route('/'),
            //            'create' => Pages\CreatePropertyRequest::route('/create'),
            //            'edit' => Pages\EditPropertyRequest::route('/{record}/edit'),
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
