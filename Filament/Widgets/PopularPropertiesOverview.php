<?php

namespace App\Filament\Widgets;

use App\Models\Property;
use Closure;
use Filament\Tables\Actions\LinkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PopularPropertiesOverview extends BaseWidget
{
    protected function getTableHeading(): string
    {
        return 'Popular Properties';
    }

    protected function getTableQuery(): Builder
    {
        return Property::withMostViewsAndLikes();
    }

    protected function getTableColumns(): array
    {

        return [
            TextColumn::make('name')
                ->searchable()
                ->limit('30')
                ->sortable(),
            TextColumn::make('price')
                ->searchable()
                //                ->money('NPR')
                ->prefix('NPR. ')
                // ->formatStateUsing(function ($state) {
                //     return formatPrice($state);
                // })
                ->sortable(),
            TextColumn::make('views')
                ->searchable()
                ->sortable(),
        ];
    }

    protected function getTableRecordUrlUsing(): ?Closure
    {
        return fn($record) => route('filament.resources.properties.edit', ['record' => $record]);
    }

    protected function getTableHeaderActions(): array
    {
        return [
            LinkAction::make('add-property')
                ->url('/admin/properties/create')
                ->icon('heroicon-o-plus')
                ->label('Add Property'),
            LinkAction::make('view-all')
                ->url('/admin/properties')
                ->icon('heroicon-o-eye')
                ->label('View All'),

        ];
    }
}
