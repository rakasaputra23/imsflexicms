<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_creates_a_valid_published_homepage(): void
    {
        $home = Page::where('is_homepage', true)->firstOrFail();

        $this->assertSame('beranda', $home->slug);
        $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $home->slug);
        $this->assertSame(Page::PUBLISHED, $home->status);
        $this->assertSame(
            ['hero_slider', 'product_showcase', 'world_map', 'news_grid', 'social_feed', 'visitor_stats'],
            $home->sections()->with('type')->get()->pluck('type.slug')->all()
        );
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Page::count());
        $this->assertSame(6, Page::first()->sections()->count());
        $this->assertSame(4, News::count());
    }

    public function test_home_renders_every_section_of_the_design(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('hero-slider', false)
            ->assertSee('To be a world class')
            ->assertSee('Track Motor Car')
            ->assertSee('Kereta Kedinasan')
            ->assertSee('PT INKA Multi Solusi Berpartisipasi dalam Gerakan Penanaman Pohon HMPI 2025 Kabupaten Madiun')
            ->assertSee('https://www.instagram.com/pt_inka/embed', false)
            ->assertSee('Produk berkualitas tinggi yang diakui secara internasional')
            ->assertSee('Selandia Baru')
            ->assertSee('Galeri')
            ->assertSee('sekretariat@inkamultisolusi.co.id')
            ->assertSee('Mitra Pertashop');
    }

    public function test_language_switch_changes_ui_and_translated_content(): void
    {
        $this->get('/')->assertSee('Selengkapnya')->assertSee('Korporasi');

        $this->get('/lang/en')->assertRedirect();

        $this->get('/')
            ->assertSee('Read more')
            ->assertSee('Corporate')
            ->assertSee('Service Train')
            ->assertDontSee('Selengkapnya');
    }

    public function test_language_switch_rejects_unknown_locale(): void
    {
        $this->get('/lang/xx')->assertNotFound();
    }

    public function test_news_pages_only_show_published_items(): void
    {
        News::create(['title' => 'Draft Rahasia', 'slug' => 'draft-rahasia', 'status' => News::DRAFT]);
        $published = News::where('status', News::PUBLISHED)->firstOrFail();

        $this->get('/berita')->assertOk()->assertDontSee('Draft Rahasia');
        $this->get('/berita/'.$published->slug)->assertOk()->assertSee($published->title);
        $this->get('/berita/draft-rahasia')->assertNotFound();
    }

    public function test_unknown_page_is_404(): void
    {
        $this->get('/halaman-tidak-ada')->assertNotFound();
    }
}
