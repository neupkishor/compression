<?php

namespace App\Filament\Widgets;

use App\Models\CompanyDetail;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CompanyDetails extends BaseWidget
{
    /** Returns the company details shown on the dashboard. */
    protected function getStats(): array
    {
        $detail = CompanyDetail::first();
        if (! $detail) {
            return [
                Stat::make('Email', 'No data'),
                Stat::make('Address', 'No data'),
                Stat::make('Contact', 'No data'),
            ];
        }

        return [
            Stat::make('Email', $detail->email),
            Stat::make('Address', $detail->address),
            Stat::make('Contact', $detail->contact),
        ];
    }
}
