<?php

namespace App\Providers;

use App\Models\NavigationMenu;
use App\Models\SiteSetting;
use App\Sections\ThemeStyles;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Data global untuk layout situs publik: menu header/footer, pengaturan situs, CSS tema.
        View::composer('layouts.site', function ($view) {
            $menu = fn (string $location) => NavigationMenu::query()
                ->where('location', $location)
                ->where('is_active', true)
                ->first()
                ?->items()
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->with(['page', 'children' => fn ($q) => $q->where('is_active', true)->with('page')])
                ->get() ?? collect();

            $view->with([
                'headerMenu' => $menu('header'),
                'footerMenu' => $menu('footer'),
                'site' => SiteSetting::map(),
                'themeCss' => ThemeStyles::css(),
            ]);
        });
    }
}
