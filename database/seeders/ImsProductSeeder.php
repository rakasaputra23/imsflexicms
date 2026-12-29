<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Enam halaman produk (kosongan) beserta section "Katalog Produk".
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsProductSeeder
 */
class ImsProductSeeder extends Seeder
{
    /** slug => [judul, judul Inggris] */
    private const PAGES = [
        'lokomotif' => ['Lokomotif', 'Locomotive'],
        'kereta-penumpang' => ['Kereta Penumpang', 'Passenger Train'],
        'kereta-berpenggerak' => ['Kereta Berpenggerak', 'Self-Propelled Train'],
        'gerbong-barang' => ['Gerbong Barang', 'Freight Wagon'],
        'kereta-khusus' => ['Kereta Khusus', 'Special Train'],
        'produk-pengembangan' => ['Produk Pengembangan', 'Development Products'],
    ];

    /** Kategori awal (contoh dari situs INKA); silakan ubah atau tambah lewat admin. */
    private const CATEGORIES = [
        'lokomotif' => ['Lokomotif Diesel Elektrik', 'Lokomotif Diesel Hidrolik'],
        'gerbong-barang' => ['Gerbong Datar', 'Gerbong Khusus'],
    ];

    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        $menu = [];
        foreach (self::PAGES as $slug => [$id, $en]) {
            $menu[] = ['label' => $id, 'label_en' => $en, 'page' => $slug];
        }

        DB::transaction(function () use ($f, $tr, $menu) {
            $catalog = SectionType::updateOrCreate(['slug' => 'product_catalog'], [
                'name' => 'Katalog Produk', 'description' => 'Menu samping, kartu kontak, dan daftar produk',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [
                    $f('menu_title', 'Judul menu samping') + $tr,
                    ['key' => 'menu_items', 'label' => 'Menu samping', 'type' => 'repeater', 'fields' => [
                        $f('label', 'Teks menu') + $tr,
                        $f('page', 'Halaman tujuan (kosong = tidak ada tautan)', 'page'),
                    ]],
                    $f('contact_label', 'Label kartu kontak') + $tr,
                    $f('contact_phone', 'Nomor telepon (kosong = kartu disembunyikan)'),
                    ['key' => 'categories', 'label' => 'Kategori (tombol filter)', 'type' => 'repeater', 'fields' => [
                        $f('name', 'Nama kategori') + ['live' => true],
                    ]],
                    ['key' => 'items', 'label' => 'Produk', 'type' => 'repeater', 'fields' => [
                        $f('title', 'Nama produk') + $tr,
                        $f('category', 'Kategori', 'select_from') + ['source' => 'categories'],
                        $f('image', 'Foto', 'image'),
                        $f('description', 'Deskripsi', 'textarea') + $tr,
                    ]],
                ],
                'default_content' => ['menu_title' => 'Produk Kami', 'menu_items' => [], 'items' => []],
            ]);
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

            foreach (self::PAGES as $slug => [$title, $en]) {
                $page = Page::firstOrCreate(['slug' => $slug], [
                    'title' => $title, 'status' => Page::PUBLISHED, 'is_homepage' => false,
                    'seo_title' => "$title - PT INKA Multi Solusi",
                ]);

                if (! $page->sections()->exists()) {
                    $rows = [
                        [$banner, 'Banner', [
                            'image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                            'title' => $title, 'title_en' => $en,
                        ], ['padding' => 'none']],
                        [$catalog, 'Katalog', [
                            'menu_title' => 'Produk Kami', 'menu_title_en' => 'Our Products', 'menu_items' => $menu,
                            'contact_label' => 'Hubungi Kami', 'contact_label_en' => 'Contact Us',
                            'contact_phone' => '(0351) 2812105', 'show_instagram' => false, 'instagram_url' => '',
                            'items' => [],
                        ], ['padding' => 'large']],
                    ];

                    foreach ($rows as $i => [$type, $name, $content, $settings]) {
                        $page->sections()->create([
                            'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                            'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => $settings,
                        ]);
                    }
                }

                // Isi kategori awal hanya jika belum pernah diatur.
                $cats = array_map(fn ($n) => ['name' => $n], self::CATEGORIES[$slug] ?? []);
                foreach ($page->sections()->where('section_type_id', $catalog->id)->get() as $section) {
                    if (! array_key_exists('categories', $section->content ?? [])) {
                        $section->update(['content' => $section->content + ['categories' => $cats]]);
                    }
                }

                NavigationItem::where('label', $title)->whereNull('page_id')->get()
                    ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
            }
        });
    }
}
