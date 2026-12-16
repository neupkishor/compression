<?php

namespace App\Filament\Widgets;

use App\Models\CompanyDetail;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class CompanyDetails extends BaseWidget
{
    protected function getCards(): array
    {
        $detail = CompanyDetail::first();
        if (! $detail) {
            return [
                Card::make('Email', 'No data'),
                Card::make('Address', 'No data'),
                Card::make('Contact', 'No data'),
            ];
        }

        return [
            Card::make('Email', $detail->email),
            Card::make('Address', $detail->address),
            Card::make('Contact', $detail->contact),
        ];
    }
}
