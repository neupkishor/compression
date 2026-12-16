<?php

namespace App\Filament\Widgets;

use App\Models\Property;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class PropertyOverview extends BaseWidget
{
    protected function getCards(): array
    {

        $total = Property::all()->count();
        $forSale = Property::where('for', 'sale')->get()->count();
        $forRent = Property::where('for', 'rent')->get()->count();
        $worth = Property::sum('price');

        return [
            Card::make('Total Properties', $total),
            Card::make('Properties For Rent', $forRent),
            Card::make('Properties For Sale', $forSale),
            Card::make('Property Worth', 'NPR. '.formatPrice($worth)),
        ];

    }
}
