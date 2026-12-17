<?php

namespace App\Filament\Resources;

use Filament\Actions;
use App\Filament\Resources\PropertyResource\Pages;
use App\Forms\Components\NumberSelector;
use App\Forms\Components\TiktokEmbed;
use App\Forms\Components\YoutubeEmbed;
use App\Models\Property;
use Closure;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Checkbox;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema as Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'Property';

    protected static ?int $navigationSort = 1;

    protected static ?int $sort = 0;

    public static function getFeatureOptions(): array
    {
        return [
            'road access' => 'Road Access',
            'bedroom' => 'Bedroom',
            'faced' => 'Faced',
            'attached bathroom' => 'Attached Bathroom',
            'furnishing' => 'Furnishing',
            'kitchen' => 'Kitchen',
            'living room' => 'Living Room',
            'bathroom' => 'Bathroom',
            'floor' => 'Floor',
            'house area' => 'Build up Area',
            'house type' => 'House Type',
            'parking' => 'Parking',
            'build year' => 'Build Year',
            'pooja room' => 'Pooja Room',
            'store room' => 'Store Room',
            'study room' => 'Study Room',
        ];
    }

    public static function form(Form $form): Form
    {
        $youtubeLinkProcessing = function (Set $set, $state) {
            if (str_contains($state, 'youtube.com')) {
                $state = str_replace('watch?v=', 'embed/', $state);
            } else {
                $state = str_replace('youtu.be', 'youtube.com/embed', $state);
            }

            if (str_contains($state, 'youtube.com')) {
                $set('youtube_link', $state);
                $set('youtube_preview', $state);
            }
        };

        $tiktokLinkProcessing = function (Set $set, $state) {

            if (str_contains($state, 'youtube.com')) {
                $state = str_replace('watch?v=', 'embed/', $state);
                $set('video_link', $state);
                $set('video_preview', $state);
            } elseif (str_contains($state, 'facebook.com')) {
                // $state = str_replace('watch?v=', 'embed/', $state);
                $set('video_link', $state);
                $set('video_preview', $state);
            } elseif (str_contains($state, 'instagram.com')) {

                $set('video_link', $state);
                $set('video_preview', $state);
                //     // Use $embedHtml in your view to embed the Reel
                // } else {
                //     // Handle error
                //     $errorMessage = $response->body();
                // }
            } else {
                $set('video_link', $state);
                $set('video_preview', $state);
            }
        };

        $priceLink = function (Set $set, $state) {
            $set('price', $state);
        };
        $calling = function (Set $set, $state) {
            $set('on_calling', $state);
        };

        $iconsMap = function (Set $set, $state) {
            if (!$state) {
                return;
            }
            $iconName = Str::kebab($state) . '.svg';
            $iconName = asset('/images/Icons/' . $iconName);
            $set('icon', $iconName);
        };

        return $form
            ->schema([

                SpatieMediaLibraryFileUpload::make('images')
                    ->required()
                    ->multiple()
                    ->columnSpanFull()
                    ->image()
                    ->hintIcon('heroicon-s-photo')
                    ->hint('Auto watermark after image upload'),

                Grid::make(4)
                    ->schema([
                        TextInput::make('code')
                            ->required()
                            ->afterStateHydrated(function (TextInput $component, $state) {
                                if ($state) {
                                    return;
                                }

                                $code = self::generateRandomCode();
                                $component->state($code);
                            })
                            ->rule('digits:5')
                            ->minLength(5)
                            ->maxLength(5)
                            ->unique(ignoreRecord: true)
                            ->autofocus()
                            ->reactive()
                            ->placeholder('00000')
                            ->label('Property Code'),

                        TextInput::make('name')
                            ->required()
                            ->placeholder('E.g: Brand new 2 BHK semi-furnished apartment in Bhaisepati')
                            ->reactive()
                            ->afterStateUpdated(function (Set $set, $state) {
                                $nameSlug = Str::slug($state);
                                $set('slug', "{$nameSlug}");
                            })
                            ->label('Property Name'),

                        Select::make('type')
                            ->options([
                                'house' => 'House',
                                'colonyhouse' => 'Colony House',
                                'apartment' => 'Apartment',
                                'land' => 'Land',
                                'commercialproperty' => 'Commercial Property',
                                'semicommercialproperty' => 'Semi Commercial Property',
                            ])

                            ->required()
                            ->reactive()
                            ->label('Property Type'),

                        Select::make('for')
                            ->options([
                                'sale' => 'Sale',
                                'rent' => 'Rent',
                                'sold' => 'Sold',
                                'rented' => 'Rented',
                                'under-construction' => 'Under Construction',
                            ])
                            ->required()
                            ->label('Property Status'),
                    ]),

                Grid::make(4)
                    ->schema([
                        Select::make('team_id')
                            ->relationship('team', 'name')
                            ->label('Team Member')
                            ->searchable()
                            ->preload()
                            ->optionsLimit(15)
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('position')
                                    ->required(),
                                TextInput::make('pinid')
                                    ->label('PIN ID')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('mail')
                                    ->label('Email')
                                    ->required()
                                    ->email()
                                    ->maxLength(255),
                            ])
                            ->createOptionAction(function (Action $action) {
                                return $action
                                    ->modalHeading('Create Team Member')
                                    ->modalButton('Create Team Member')
                                    ->modalWidth('lg');
                            }),
                    ]),

                TextInput::make('slug')
                    ->reactive()
                    ->required()
                    ->hidden()
                    ->maxLength(255),

                Grid::make(4)
                    ->schema([
                        TextInput::make('price')
                            ->reactive()
                            ->prefix('NPR. ')
                            ->placeholder('E.g: 1000000')
                            ->afterStateUpdated($priceLink)
                            ->afterStateHydrated($priceLink)
                            ->label('Property Price'),

                        TextInput::make('area')
                            ->required()
                            ->label(fn(Get $get) => $get('type') === 'apartment' ? 'Build up Area' : 'Land Area')
                            ->placeholder(fn(Get $get) => $get('type') === 'apartment' ? 'E.g: 1500 sq.ft' : 'E.g: 2.5 Aana'),

                        TextInput::make('location')
                            ->required()
                            ->placeholder('E.g: Bhaisepati')
                            ->label('Property Address')
                            ->hintIcon('heroicon-s-map-pin')
                            ->hint('Map'),

                        Select::make('city')
                            ->options(config('cities'))
                            ->searchable()
                            ->required()
                            ->hintIcon('heroicon-s-map-pin')
                            ->hint('Map'),

                    ]),

                RichEditor::make('description')
                    ->toolbarButtons([])
                    ->placeholder('E.g: Presenting an exquisite opportunity to own a truly remarkable property located in close proximity to the renowned Tampoo Park, right off the Imadol Ring Road. ')
                    ->hintIcon('heroicon-s-bell')
                    ->hint('Empty description generates automatic description.')
                    ->columnSpanFull(),

                Grid::make()
                    ->schema([

                        TextInput::make('youtube_link')
                            ->reactive()
                            ->afterStateUpdated($youtubeLinkProcessing)
                            ->afterStateHydrated($youtubeLinkProcessing)
                            ->columnSpan(2)
                            ->placeholder('E.g: https://www.youtube.com/embed/xxxx')
                            ->label('Youtube Video Link')
                            ->hintIcon('heroicon-s-clipboard')
                            ->hint('Paste the video link from youtube'),

                        TextInput::make('video_link')
                            ->reactive()
                            ->columnSpan(2)
                            ->placeholder('E.g: https://www.tiktok.com/@propertyinnepal/video/7270491713964133633')
                            ->afterStateUpdated($tiktokLinkProcessing)
                            ->afterStateHydrated($tiktokLinkProcessing)
                            ->label('Video Link')
                            ->hintIcon('heroicon-s-clipboard')
                            ->hint('Paste the video link'),

                        Grid::make()
                            ->schema([
                                YoutubeEmbed::make('youtube_preview')
                                    ->hidden(
                                        fn(Get $get) => !str_contains($get('youtube_link'), 'youtu')
                                    )
                                    ->label('Youtube Preview'),

                                TiktokEmbed::make('video_preview')
                                    ->hidden(
                                        fn(Get $get) => !filter_var($get('video_link'), FILTER_VALIDATE_URL)
                                    )
                                    ->label('Video Preview'),
                            ]),

                    ])->columns(4),

                Toggle::make('is_premium')
                    ->required(),
                Toggle::make('is_featured')
                    ->label("Exclusive Property")
                    ->required(),

                Grid::make()
                    ->schema(function (Get $get) {
                        $schema = [];
                        $numericFeatures = [
                            'bedroom',
                            'bathroom',
                            'parking',
                            'attached bathroom',
                            'kitchen',
                            'living room',
                            'pooja room',
                            'store room',
                            'study room',
                        ];

                        $isApartment = $get('type') === 'apartment';

                        foreach (self::getFeatureOptions() as $key => $label) {
                            // For apartment, don't show Build up Area in features (it's the main area field)
                            if ($key === 'house area' && $isApartment) {
                                continue;
                            }
                            // For apartment, don't show Build year
                            if ($key === 'build year' && $isApartment) {
                                continue;
                            }
                            $fieldKey = Str::slug($key, '_');

                            if ($key === 'furnishing') {
                                $schema[] = Select::make("features_raw.{$fieldKey}")
                                    ->label($label)
                                    ->options([
                                        'Non-Furnished' => 'Non-Furnished',
                                        'Semi-Furnished' => 'Semi-Furnished',
                                        'Fully Furnished' => 'Fully Furnished',
                                    ])
                                    ->placeholder('Select furnishing status');
                            } elseif ($key === 'house type') {
                                $schema[] = Select::make("features_raw.{$fieldKey}")
                                    ->label($isApartment ? 'Apartment Type' : $label)
                                    ->options($isApartment ? [
                                        'Low Rise' => 'Low Rise',
                                        'High Rise' => 'High Rise',
                                    ] : [
                                        'Bungalow' => 'Bungalow',
                                        'Semi bungalow' => 'Semi bungalow',
                                        'Villa' => 'Villa',
                                    ])
                                    ->placeholder($isApartment ? 'Select apartment type' : 'Select house type');
                            } elseif (in_array($key, $numericFeatures)) {
                                $schema[] = NumberSelector::make("features_raw.{$fieldKey}")
                                    ->label($label);
                            } else {
                                $schema[] = TextInput::make("features_raw.{$fieldKey}")
                                    ->label($label)
                                    ->placeholder("Enter {$label}");
                            }
                        }
                        return $schema;
                    })
                    ->columns(4),

                Grid::make()
                    ->schema([
                        Select::make('facilities')
                            ->relationship('facilities', 'name')
                            ->options(function (Get $get) {
                                // Get all available facilities from the relationship
                                $allFacilities = \App\Models\Facility::pluck('name', 'id')->toArray();

                                // Get currently selected facility IDs
                                $selectedFacilityIds = $get('facilities') ?? [];

                                // Filter out already selected facilities
                                return collect($allFacilities)
                                    ->except($selectedFacilityIds)
                                    ->toArray();
                            })
                            ->preload()
                            ->searchable()
                            ->multiple()
                            ->required(),
                    ])->columns(1),

                Grid::make()
                    ->schema([
                        TextInput::make('owner_name')
                            ->placeholder('E.g: Hari Oli')
                            ->label('Owner Name'),

                        TextInput::make('phone_number')
                            ->placeholder('E.g: 9841000000')
                            ->label('📞 Phone Number'),

                        TextInput::make('reference')
                            ->placeholder('E.g: Agent XYZ'),

                        TextInput::make('reported_by')
                            ->placeholder('E.g: Agent ABC'),

                        Textarea::make('remarks')
                            ->placeholder('E.g: This property is located in a prime location and is suitable for both residential and commercial purposes.'),

                    ])->hidden(function (string $context) {
                        return auth()->user()->username !== config('app.username') && $context === 'edit';
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        $link = config('app.url') . '/admin/properties/';

        return $table
            ->columns([

                SpatieMediaLibraryImageColumn::make('images')
                    ->toggleable()
                    ->tooltip('Click to download')
                    ->action(function ($record) {
                        $extension = $record->getFirstMedia()->extension;

                        return response()->download($record->getFirstMediaPath(), $record->code . '.' . $extension);
                    }),
                TextColumn::make('code')
                    ->toggleable()
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_sold')
                    ->label('Sold')
                    ->toggleable()
                    ->boolean()
                    ->trueIcon('heroicon-o-x-circle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->getStateUsing(function ($record) {
                        return $record->for === 'sold';
                    })
                    ->action(function ($record, $column) {
                        $isSold = $record->for === 'sold';
                        $newStatus = $isSold ? 'sale' : 'sold';

                        $record->update([
                            'for' => $newStatus
                        ]);

                        $column->record($record);
                    }),
                // TextColumn::make('views')
                //     ->toggleable(isToggledHiddenByDefault: true)
                //     ->sortable(),
                // TextColumn::make('type')
                //     ->toggleable(),
                // TextColumn::make('for')
                //     ->toggleable(),
                TextColumn::make('name')
                    ->toggleable()
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                TextColumn::make('area')
                    ->toggleable(),
                TextColumn::make('price')
                    ->toggleable()
                    ->prefix('NPR. ')
                    ->searchable()
                    ->sortable(),

                CheckboxColumn::make('is_featured')
                    ->label('Exclusive')
                    ->toggleable(),
                CheckboxColumn::make('is_premium')
                    ->toggleable(),
                TextColumn::make('team.name')
                    ->label('Team Member')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('owner_name')
                    ->label('Owner Name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                // TextColumn::make('youtube_link')
                //     ->toggleable(isToggledHiddenByDefault: true)
                //     ->limit(30)
                //     ->url(fn($record) => $record ? $record->video_link : null)
                //     ->openUrlInNewTab()
                //     ->searchable(),
                // TextColumn::make('owner_name')
                //     ->hidden(function () {
                //         return auth()->user()->username !== config('app.username');
                //     })
                //     ->searchable(),
                // TextColumn::make('phone_number')
                //     ->hidden(function () {
                //         return auth()->user()->username !== config('app.username');
                //     })
                //     ->searchable(),
                // TextColumn::make('reference')
                //     ->hidden(function () {
                //         return auth()->user()->username !== config('app.username');
                //     })
                //     ->searchable(),
            ])->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'house' => 'House',
                        'colonyhouse' => 'Colony House',
                        'apartment' => 'Apartment',
                        'land' => 'Land',
                        'commercialproperty' => 'Commercial Property',
                        'semicommercialproperty' => 'Semi Commercial Property',
                    ])->label('Property Type'),
                SelectFilter::make('for')
                    ->options([
                        'sale' => 'Sale',
                        'rent' => 'Rent',
                    ])->label('Property For'),
            ])
            ->actions([
                Actions\Action::make('images')
                    ->icon('heroicon-s-arrow-down-tray')
                    ->action(function (Model $record) {
                        $medias = $record->getMedia();
                        $fileName = 'property_images.zip';

                        if (!$medias) {
                            return redirect()->back()->with('error', 'No images found');
                        }

                        $zip = new \ZipArchive();
                        $zip->open($fileName, \ZipArchive::CREATE);
                        foreach ($medias as $media) {
                            $zip->addFile($media->getPath(), $media->file_name);
                        }
                        $zip->close();

                        return response()->download($fileName)->deleteFileAfterSend(true);
                    })
                    ->hidden(function (Model $record) {
                        return $record->getMedia()->count() === 0;
                    }),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make(),
                ExportBulkAction::make()->exports([
                    ExcelExport::make()->withColumns([
                        Column::make('s/n')
                            ->formatStateUsing(fn($record) => ''),
                        Column::make('code')
                            ->heading('PIN Code'),
                        Column::make('image_link')
                            ->heading('Property Image')
                            ->formatStateUsing(fn($record) => "=HYPERLINK(\"{$record->getFirstMediaUrl()}\")")
                            ->width(20),
                        Column::make('price')
                            ->heading('Price'),
                        Column::make('location'),
                        Column::make('owner_name'),
                        Column::make('phone_number')
                            ->heading('Owner Number'),
                        Column::make('team.name')
                            ->heading('Property By'),
                        Column::make('reference')
                            ->heading('Referral By'),
                        Column::make('remarks'),
                    ])
                        ->withFilename('Properties_Export_' . date('Y-m-d'))
                ])
                    ->icon('heroicon-o-document-arrow-down')
                    ->label('Export to Excel'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProperties::route('/'),
            'create' => Pages\CreateProperty::route('/create'),
            'edit' => Pages\EditProperty::route('/{record}/edit'),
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

    protected static function generateRandomCode(): string
    {
        // Always return a 5-digit, zero-padded string (e.g. 00042)
        $code = str_pad((string) rand(1, 99999), 5, '0', STR_PAD_LEFT);

        while (self::getModel()::where('code', $code)->exists()) {
            $code = str_pad((string) rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
