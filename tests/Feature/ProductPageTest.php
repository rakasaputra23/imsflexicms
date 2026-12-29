<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Sections\Products;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_links_to_product_detail(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/lokomotif')->assertOk()->assertSee('/produk/contoh-lokomotif-1', false);
        $this->get('/produk/contoh-lokomotif-1')->assertOk()
            ->assertSee('Contoh Produk Lokomotif 1')->assertSee('Data Teknis')->assertSee('Informasi Tambahan');
        $this->withSession(['locale' => 'en'])->get('/produk/contoh-lokomotif-1')->assertOk();
        $this->get('/produk/tidak-ada')->assertNotFound();

        Page::where('slug', 'lokomotif')->update(['status' => Page::DRAFT]);
        $this->get('/produk/contoh-lokomotif-1')->assertNotFound();
    }

    public function test_reseeding_keeps_admin_products_and_duplicate_names_get_unique_urls(): void
    {
        $this->seed(DatabaseSeeder::class);
        $section = Page::where('slug', 'lokomotif')->firstOrFail()->sections()
            ->whereHas('type', fn ($q) => $q->where('slug', 'product_catalog'))->firstOrFail();
        $section->update(['content' => ['items' => [['title' => 'Sama'], ['title' => 'Sama']]] + $section->content]);

        $this->seed(DatabaseSeeder::class);

        $this->assertArrayHasKey('sama', Products::all());
        $this->assertArrayHasKey('sama-2', Products::all());
    }
}
