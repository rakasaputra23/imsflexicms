<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\PageSection;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FlexiStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total halaman', Page::count()),
            Stat::make('Published', Page::where('status', Page::PUBLISHED)->count()),
            Stat::make('Draft', Page::where('status', Page::DRAFT)->count()),
            Stat::make('Total section', PageSection::count()),
        ];
    }
}
