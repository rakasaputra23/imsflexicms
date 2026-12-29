<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Berita" (/berita). Daftar beritanya tetap diisi lewat menu Konten > Berita.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsNewsSeeder
 */
class ImsNewsSeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];

        DB::transaction(function () use ($f) {
            $grid = SectionType::updateOrCreate(['slug' => 'news_grid'], [
                'name' => 'Berita Grid', 'description' => 'Daftar berita dengan pencarian',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [
                    $f('placeholder', 'Teks kotak pencarian') + ['translatable' => true],
                    $f('per_page', 'Jumlah berita per halaman (4-24)', 'number'),
                ],
                'default_content' => ['per_page' => 8],
            ]);
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

            $page = Page::firstOrCreate(['slug' => 'berita'], [
                'title' => 'Berita', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Berita - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $rows = [
                    [$banner, 'Banner', ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Berita IMS', 'title_en' => 'IMS News'], 'none'],
                    [$grid, 'Daftar Berita', ['placeholder' => 'Cari berdasarkan judul', 'placeholder_en' => 'Search by title',
                        'per_page' => 8], 'medium'],
                ];
                foreach ($rows as $i => [$type, $name, $content, $padding]) {
                    $page->sections()->create([
                        'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content,
                        'settings' => ['padding' => $padding],
                    ]);
                }
            }

            // Menu "Berita" yang belum diatur admin diarahkan ke halaman ini.
            NavigationItem::where('label', 'Berita')->whereNull('page_id')
                ->where(fn ($q) => $q->whereNull('url')->orWhereIn('url', ['', '#', '/berita']))->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }
}
