<?php

namespace App\Filament\Widgets;

use Filament\Actions;
use App\Models\Contact;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class ContactsOverview extends BaseWidget
{
    protected function getTableHeading(): string
    {
        return 'People Contacting Us';
    }

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Relations\Relation|Builder
    {
        return Contact::latest()->take(5);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('location')
                ->limit(20)
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),

        ];
    }

    protected function getTableHeaderActions(): array
    {
        return [
            Action::make('view-all')
                ->url('/admin/contacts')
                ->icon('heroicon-o-eye')
                ->label('View All'),
        ];
    }
}
