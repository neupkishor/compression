<?php

namespace App\Filament\Widgets;

use App\Models\Property;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PropertyOverview extends BaseWidget
{
    /** Returns the property statistics shown on the dashboard. */
    protected function getStats(): array
    {

        $total = Property::count();
        $forSale = Property::where('for', 'sale')->count();
        $forRent = Property::where('for', 'rent')->count();
        $worth = Property::sum('price');

        return [
            Stat::make('Total Properties', $total),
            Stat::make('Properties For Rent', $forRent),
            Stat::make('Properties For Sale', $forSale),
            Stat::make('Property Worth', 'NPR. ' . formatPrice($worth)),
        ];

    }
}
