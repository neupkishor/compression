<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\CompanyDetailResource\Pages;
use App\Models\CompanyDetail;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class CompanyDetailResource extends Resource
{
    protected static ?string $model = CompanyDetail::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Company Details';

    protected static string|\UnitEnum|null $navigationGroup = 'Contents';

    protected static ?string $modelLabel = 'Company Details';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('facebook')
                    ->label('Facebook Link')
                    ->maxLength(255),
                TextInput::make('instagram')
                    ->label('Instagram Link')
                    ->maxLength(255),
                TextInput::make('tiktok')
                    ->label('Tiktok Link')
                    ->maxLength(255),
                TextInput::make('whatsapp')
                    ->label('Whatsapp Link')
                    ->maxLength(255),
                TextInput::make('youtube')
                    ->label('Youtube Channel')
                    ->maxLength(255),
                TextInput::make('linkedin')
                    ->label('LinkedIn Profile')
                    ->maxLength(255),
                TextInput::make('website')
                    ->label('Website')
                    ->maxLength(255),
                TextInput::make('address')
                    ->label('Company Location')
                    ->maxLength(255),
                TextInput::make('contact')
                    ->label('Company Contact')
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Company Email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('total_clients')
                    ->label('Total Number of Clients')
                    ->maxLength(255),
                SpatieMediaLibraryFileUpload::make('logo')
                    ->label('Company Logo')
                    ->required()
                    ->image()
                    ->conversion('thumb')
                    ->responsiveImages(),
                TextInput::make('slogan')
                    ->label('Company Slogan')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')
                    ->toggleable()
                    ->conversion('thumb'),
                TextColumn::make('slogan')
                    ->toggleable()
                    ->limit(30),
                TextColumn::make('facebook')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('instagram')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('tiktok')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('youtube')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('whatsapp')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('linkedin')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('website')->toggleable(isToggledHiddenByDefault: true)
                    ->limit(30),
                TextColumn::make('total_clients')->toggleable(),
                TextColumn::make('address')->toggleable()
                    ->limit(30),
                TextColumn::make('contact')->toggleable(),
                TextColumn::make('email')->toggleable(),

                TextColumn::make('created_at')->toggleable()
                    ->dateTime(),
            ])
            ->filters([
                //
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

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanyDetails::route('/'),
            'create' => Pages\CreateCompanyDetail::route('/create'),
            'edit' => Pages\EditCompanyDetail::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        if (CompanyDetail::all()->count() > 0) {
            Notification::make()
                ->title('Cannot Add More Data')
                ->send();

            return false;
        }

        return true;
    }
}
