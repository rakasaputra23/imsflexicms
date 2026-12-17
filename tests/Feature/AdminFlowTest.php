<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\NavigationMenus\Pages\EditNavigationMenu;
use App\Filament\Resources\NavigationMenus\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\RelationManagers\SectionsRelationManager;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\News;
use App\Models\Page;
use App\Models\SectionType;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::firstOrFail());
        Filament::setCurrentPanel('admin');
    }

    public function test_admin_can_create_published_news(): void
    {
        Livewire::test(CreateNews::class)
            ->fillForm(['title' => 'Uji Berita', 'slug' => 'uji-berita', 'status' => News::PUBLISHED, 'title_en' => 'Test News'])
            ->call('create')
            ->assertHasNoFormErrors();

        $news = News::where('slug', 'uji-berita')->firstOrFail();
        $this->assertNotNull($news->published_at);
    }

    public function test_admin_can_save_site_settings(): void
    {
        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['office_title' => 'Kantor Uji', 'social_facebook' => 'https://facebook.com/x'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Kantor Uji', SiteSetting::map()['office_title']);
    }

    public function test_admin_can_add_hero_slider_section_with_english_fields(): void
    {
        $page = Page::where('is_homepage', true)->firstOrFail();
        $type = SectionType::where('slug', 'hero_slider')->firstOrFail();

        Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $page, 'pageClass' => EditPage::class])
            ->callTableAction('create', data: [
                'section_type_id' => $type->id,
                'name' => 'Hero uji',
                'is_visible' => true,
                'content' => [
                    'slides' => [['tagline' => 'Halo', 'tagline_en' => 'Hello']],
                    'categories' => [['label' => 'Lok', 'label_en' => 'Loco', 'url' => 'https://x.test']],
                    'autoplay_seconds' => 5,
                ],
            ])
            ->assertHasNoTableActionErrors();

        $section = $page->sections()->where('name', 'Hero uji')->firstOrFail();
        $this->assertSame('Hello', $section->content['slides'][0]['tagline_en']);
    }

    public function test_admin_can_add_menu_item(): void
    {
        $menu = NavigationMenu::where('slug', 'main')->firstOrFail();

        Livewire::test(ItemsRelationManager::class, ['ownerRecord' => $menu, 'pageClass' => EditNavigationMenu::class])
            ->callTableAction('create', data: ['label' => 'Uji Menu', 'label_en' => 'Test Menu', 'url' => '/berita', 'is_active' => true])
            ->assertHasNoTableActionErrors();

        $this->assertTrue(NavigationItem::where('label', 'Uji Menu')->exists());
    }
}
