<?php

namespace App\Filament\Resources\PropertyResource\Pages;

use App\Filament\Resources\PropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProperty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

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

        if (!isset($data['video_url'])) {
            return $data;
        }

        str_contains($data['video_url'], 'youtube.com') ? $data['video_url'] = str_replace('watch?v=', 'embed/', $data['video_url']) : $data['video_url'] = str_replace('youtu.be', 'youtube.com/embed', $data['video_url']);
        $data['facilities']['user_id'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
