<?php

namespace App\Filament\Widgets;

use App\Models\Blog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogsOverview extends BaseWidget
{
    /** Returns the blog statistics shown on the dashboard. */
    protected function getStats(): array
    {

        $totalViews = Blog::sum('views');

        $totalLikes = Blog::sum('likes');

        return [
            Stat::make('Blogs', Blog::count()),
            Stat::make('Blogs Reach', $totalViews),
            Stat::make('Blogs Loved', $totalLikes),
        ];
    }
}
