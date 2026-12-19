<?php

namespace App\Filament\Widgets;

use App\Models\News;
use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FlexiStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total halaman', Page::count())
                ->description('Seluruh halaman situs')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
            Stat::make('Published', Page::where('status', Page::PUBLISHED)->count())
                ->description('Tampil di situs publik')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Draft', Page::where('status', Page::DRAFT)->count())
                ->description('Belum dipublikasikan')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning'),
            Stat::make('Berita', News::count())
                ->description('Artikel berita')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('danger'),
        ];
    }
}
