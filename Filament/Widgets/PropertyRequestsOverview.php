<?php

namespace App\Filament\Widgets;

use Filament\Actions;
use App\Models\PropertyRequest;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PropertyRequestsOverview extends BaseWidget
{
    protected function getTableHeading(): string
    {
        return 'Property Requests';
    }

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Relations\Relation|Builder
    {
        return PropertyRequest::latest()->take(5);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('price')
                ->searchable()
                ->formatStateUsing(function ($state) {
                    return formatPrice($state);
                })
                ->prefix('NPR. ')
                ->sortable(),
            TextColumn::make('location')
                ->searchable()
                ->sortable(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getTableHeaderActions(): array
    {
        return [
            Action::make('view-all')
                ->url('/admin/property-requests')
                ->icon('heroicon-o-eye')
                ->label('View All'),
        ];
    }
}
