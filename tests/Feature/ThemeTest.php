<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageTheme;
use App\Models\User;
use App\Sections\ThemeStyles;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_changes_theme_and_reseeding_keeps_it(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::firstOrFail());
        Filament::setCurrentPanel('admin');

        Livewire::test(ManageTheme::class)
            ->fillForm(['panel' => '#0f5132', 'heading_font' => 'Poppins, Arial, sans-serif'])
            ->call('save')->assertHasNoFormErrors();

        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('--panel:#0f5132', false)->assertSee('family=Poppins', false);

        Livewire::test(ManageTheme::class)->callAction('reset');
        $this->assertSame(ThemeStyles::DEFAULTS, ThemeStyles::values());
    }

    public function test_home_product_cards_open_product_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['pertashop', 'kereta-kedinasan', 'track-motor-car'] as $slug) {
            $this->get('/')->assertSee("/produk/$slug", false);
            $this->get("/produk/$slug")->assertOk();
        }
    }
}
