<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\UserMenuItem;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Filament::registerNavigationGroups([
            'Property',
            'Blogs',
            'Contents',
        ]);

        Page::$reportValidationErrorUsing = function (ValidationException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();
        };

        Filament::serving(function () {
            Filament::registerNavigationItems([
                NavigationItem::make('Front-end')
                    ->url('https://propertyinnepal.com.np', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->activeIcon('heroicon-s-globe-alt'),
            ]);

            Filament::registerUserMenuItems([
                UserMenuItem::make()
                    ->label('New Property')
                    ->url(route('filament.resources.properties.create'))
                    ->icon('heroicon-o-view-grid'),
            ]);
        });

    }
}
