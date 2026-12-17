<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-phone';

    protected static string|\UnitEnum|null $navigationGroup = 'Customers';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('location')
                    ->required()
                    ->maxLength(255),
                TextInput::make('budget')
                    ->numeric()
                    ->minValue(0)
                    ->numeric()
                    ->maxLength(255),
                MarkdownEditor::make('message')
                    ->required()
                    ->columnSpanFull()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->toggleable(),
                TextColumn::make('email')->toggleable(),
                TextColumn::make('location')->toggleable()
                    ->limit(50),
                TextColumn::make('budget')->toggleable()
                    ->prefix('NPR. ')
                    ->formatStateUsing(function ($state) {
                        return formatPrice($state);
                    }),
                TextColumn::make('created_at')->toggleable(isToggledHiddenByDefault: true)
                    ->dateTime(),
            ])->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Actions\ViewAction::make(),
                Actions\Action::make('pdf')
                    ->label('PDF')
                    ->color('success')
                    ->icon('heroicon-s-arrow-down-tray')
                    ->action(function (Model $record) {
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadHtml(
                                view('pdf', ['records' => $record])
                            )->stream();
                        }, 'contacts.pdf');
                    }),
                //                Actions\EditAction::make(),
            ])
            ->bulkActions([
                //                Actions\DeleteBulkAction::make(),
                Actions\BulkAction::make('pdf')
                    ->action(function (Collection $records) {
                        return response()->streamDownload(function () use ($records) {
                            echo Pdf::loadHtml(
                                view('pdf', ['records' => $records])
                            )->stream();
                        }, 'contacts.pdf');
                    })
                    ->icon('heroicon-s-arrow-down-tray')
                    ->label('PDF')
                    ->extraAttributes(['title' => 'Download PDF']),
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
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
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
