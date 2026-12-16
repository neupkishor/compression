<?php

namespace App\Filament\Resources\PropertyResource\Pages;

use App\Filament\Resources\PropertyResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProperty extends EditRecord
{
    protected static string $resource = PropertyResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\Action::make('download_images')
                ->icon('heroicon-o-cloud-download')
                ->tooltip('Download Watermark Image')
                ->action(function () {
                    $record = $this->getRecord();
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
                ->hidden(function () {
                    return $this->getRecord()->getMedia()->isEmpty();
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['youtube_link'])) {
            str_contains($data['youtube_link'], 'youtube.com') ? $data['youtube_link'] = str_replace('watch?v=', 'embed/', $data['youtube_link']) : $data['youtube_link'] = str_replace('youtu.be', 'youtube.com/embed', $data['youtube_link']);
        }

        if (isset($data['features']) && is_array($data['features'])) {
            $featuresRaw = [];
            foreach ($data['features'] as $feature) {
                if (isset($feature['name']) && isset($feature['value'])) {
                    $sluggedKey = \Illuminate\Support\Str::slug($feature['name'], '_');
                    $featuresRaw[$sluggedKey] = $feature['value'];
                    // For apartment, fill main area from 'house area' feature if area is empty
                    if (($data['type'] ?? null) === 'apartment' && $feature['name'] === 'house area' && empty($data['area'])) {
                        $data['area'] = $feature['value'];
                    }
                }
            }
            $data['features_raw'] = $featuresRaw;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['features_raw'])) {
            $features = [];
            $options = PropertyResource::getFeatureOptions();

            foreach ($options as $originalKey => $label) {
                $sluggedKey = \Illuminate\Support\Str::slug($originalKey, '_');
                if (isset($data['features_raw'][$sluggedKey]) && !empty($data['features_raw'][$sluggedKey])) {

                    $iconName = \Illuminate\Support\Str::kebab($originalKey) . '.svg';
                    $iconPath = asset('/images/Icons/' . $iconName);

                    $features[] = [
                        'name' => $originalKey,
                        'value' => $data['features_raw'][$sluggedKey],
                        'icon' => $iconPath,
                    ];
                }
            }
            $data['features'] = $features;
            unset($data['features_raw']);
        }

        // Sync main area field into features: 'house area' (Build up Area) for apartment, 'land size' for others
        if (!isset($data['features']) || !is_array($data['features'])) {
            $data['features'] = [];
        }

        // Remove existing area-related features so we add the correct one for current type
        $data['features'] = array_filter($data['features'], function ($feature) {
            return isset($feature['name']) && !in_array($feature['name'], ['land size', 'house area'], true);
        });

        if (isset($data['area']) && $data['area'] !== '') {
            $isApartment = ($data['type'] ?? null) === 'apartment';
            if ($isApartment) {
                $iconName = 'house-area.svg';
                $data['features'][] = [
                    'name' => 'house area',
                    'value' => $data['area'],
                    'icon' => asset('/images/Icons/' . $iconName),
                ];
            } else {
                $iconName = 'land-size.svg';
                $data['features'][] = [
                    'name' => 'land size',
                    'value' => $data['area'],
                    'icon' => asset('/images/Icons/' . $iconName),
                ];
            }
        }

        $data['features'] = array_values($data['features']);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
