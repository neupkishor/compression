<?php

namespace App\Filament\Widgets;

use App\Models\Blog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class BlogsOverview extends BaseWidget
{
    protected function getCards(): array
    {

        $totalViews = Blog::sum('views');

        $totalLikes = Blog::sum('likes');

        return [
            Card::make('Blogs', Blog::all()->count()),
            Card::make('Blogs Reach', $totalViews),
            Card::make('Blogs Loved', $totalLikes),
        ];
    }
}
