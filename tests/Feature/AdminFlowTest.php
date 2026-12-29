<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\NavigationMenus\Pages\EditNavigationMenu;
use App\Filament\Resources\NavigationMenus\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\Pages\Pages\CreateSection;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\EditSection;
use App\Filament\Resources\Pages\RelationManagers\SectionsRelationManager;
use App\Filament\Resources\Pages\PageResource;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\News;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use App\Models\SiteSetting;
use App\Models\User;
use App\Sections\SectionRenderer;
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

        Livewire::withQueryParams(['type' => $type->id])
            ->test(CreateSection::class, ['record' => $page->getKey()])
            ->fillForm([
                'name' => 'Hero uji',
                'content' => [
                    'slides' => [['tagline' => 'Halo', 'tagline_en' => 'Hello']],
                    'categories' => [['label' => 'Lok', 'label_en' => 'Loco', 'url' => 'https://x.test']],
                    'autoplay_seconds' => 5,
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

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

    /** Setiap section bawaan harus bisa dibuka dan disimpan ulang tanpa error dan tanpa mengubah isinya. */
    public function test_every_seeded_section_can_be_resaved_unchanged(): void
    {
        foreach (PageSection::with('page')->get() as $section) {
            $before = $section->content;
            $html = app(SectionRenderer::class)->render($section);

            Livewire::test(EditSection::class, ['record' => $section->page_id, 'section' => $section->id])
                ->call('save')
                ->assertHasNoFormErrors();

            $section->refresh()->load('type');
            // Spasi antar tag boleh berbeda karena editor teks merapikan HTML.
            $normalize = fn (string $h): string => preg_replace('/>\s+</', '><', $h);
            $this->assertSame($normalize($html), $normalize(app(SectionRenderer::class)->render($section)), "{$section->page->slug} / {$section->name}: ".json_encode($before));
        }
    }

    public function test_section_pages_render_and_reject_foreign_section(): void
    {
        $section = PageSection::firstOrFail();
        $other = Page::whereKeyNot($section->page_id)->firstOrFail();
        $type = SectionType::where('status', 'active')->firstOrFail();

        $create = PageResource::getUrl('sections.create', ['record' => $section->page_id]);
        $this->get($create)->assertOk()->assertSee($type->name);
        $this->get($create.'?type='.$type->id)->assertOk()->assertSee('Simpan');
        $this->get(PageResource::getUrl('sections.edit', ['record' => $section->page_id, 'section' => $section->id]))->assertOk();
        $this->get(PageResource::getUrl('sections.edit', ['record' => $other->id, 'section' => $section->id]))->assertNotFound();
        Livewire::test(SectionsRelationManager::class, ['ownerRecord' => $section->page, 'pageClass' => EditPage::class])
            ->assertOk()->assertSee('Tambah section');
    }
}
