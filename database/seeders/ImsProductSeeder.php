<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use App\Sections\Products;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Enam halaman produk beserta section "Katalog Produk" dan contoh produk (dummy).
 * Aman dijalankan ulang: contoh hanya diisikan ke katalog yang masih kosong.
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
                        $f('slug', 'Alamat halaman detail (slug)') + ['help' => 'Boleh kosong; dibuat otomatis dari nama produk. Contoh: lokomotif-contoh.'],
                        $f('category', 'Kategori', 'select_from') + ['source' => 'categories'],
                        $f('image', 'Foto', 'image'),
                        $f('description', 'Deskripsi singkat', 'textarea') + $tr,
                        $f('gallery', 'Foto tambahan (halaman detail)', 'gallery'),
                        $f('body', 'Deskripsi lengkap (tab Deskripsi)', 'richtext') + $tr,
                        ['key' => 'specs', 'label' => 'Data teknis', 'type' => 'repeater', 'help' => 'Tampil di tab Informasi Tambahan.', 'fields' => [
                            $f('label', 'Nama spesifikasi') + $tr,
                            $f('value', 'Nilai') + $tr,
                        ]],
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

                // Contoh produk hanya untuk katalog yang masih kosong.
                foreach ($page->sections()->where('section_type_id', $catalog->id)->get() as $section) {
                    if (empty($section->content['items'])) {
                        $section->update(['content' => array_merge($section->content ?? [], ['items' => $this->samples($slug, $title, $en)])]);
                    }
                }

                NavigationItem::where('label', $title)->whereNull('page_id')->get()
                    ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
            }

            $this->linkShowcase($catalog);
        });
    }

    /** Kartu "Produk" di beranda yang belum bertautan dihubungkan ke halaman detail produk. */
    private function linkShowcase(SectionType $catalog): void
    {
        $type = SectionType::where('slug', 'product_showcase')->first();
        if (! $type) {
            return;
        }

        // Tambahkan pilihan "Produk" pada form kartu.
        $schema = $type->schema;
        foreach ($schema as &$field) {
            if ($field['key'] === 'items' && ! in_array('product', array_column($field['fields'], 'key'), true)) {
                $field['fields'][] = ['key' => 'product', 'label' => 'Tautkan ke produk', 'type' => 'product',
                    'help' => 'Jika dipilih, kartu membuka halaman detail produk dan URL manual diabaikan.'];
            }
        }
        unset($field);
        $type->update(['schema' => $schema]);

        $defaults = ['Pertashop' => 'produk-pengembangan', 'Kereta Kedinasan' => 'kereta-khusus', 'Track Motor Car' => 'kereta-khusus'];

        foreach ($type->pageSections()->get() as $section) {
            $content = $section->content ?? [];

            foreach ($content['items'] ?? [] as $i => $card) {
                $title = $card['title'] ?? '';
                $slug = $defaults[$title] ?? null;
                if (! $slug || ! empty($card['product']) || ! in_array($card['url'] ?? '', ['', '#'], true)) {
                    continue;
                }

                $target = Page::where('slug', $slug)->first()?->sections()->where('section_type_id', $catalog->id)->first();
                if (! $target) {
                    continue;
                }

                $items = $target->content['items'] ?? [];
                if (! in_array($title, array_column($items, 'title'), true)) {
                    $sample = $this->samples($slug, self::PAGES[$slug][0], self::PAGES[$slug][1])[0];
                    $items[] = array_merge($sample, [
                        'title' => $title, 'title_en' => null, 'slug' => Str::slug($title),
                        'image' => $card['image'] ?? null, 'category' => null,
                    ]);
                    $target->update(['content' => array_merge($target->content, ['items' => $items])]);
                }

                $found = collect(Products::all())->search(fn ($p) => $p['section'] === $target->id && ($p['item']['title'] ?? '') === $title);
                if ($found !== false) {
                    $content['items'][$i]['product'] = $found;
                }
            }

            $section->update(['content' => $content]);
        }
    }

    /** Data dummy, bukan produk asli: ganti lewat admin sebelum website tayang. */
    private function samples(string $slug, string $title, string $en): array
    {
        $categories = self::CATEGORIES[$slug] ?? [''];

        return array_map(fn (string $category, int $i) => [
            'title' => "Contoh Produk $title ".($i + 1),
            'title_en' => "Sample $en Product ".($i + 1),
            'slug' => "contoh-$slug-".($i + 1),
            'category' => $category ?: null,
            'image' => null,
            'gallery' => [],
            'description' => 'Ini data contoh PT IMS. Ganti dengan ringkasan produk yang sebenarnya.',
            'description_en' => 'This is PT IMS sample data. Replace it with the real product summary.',
            'body' => '<p>Tulis penjelasan lengkap produk di sini: fungsi, keunggulan, dan penggunaannya.</p><p>Seluruh isi halaman ini adalah contoh.</p>',
            'body_en' => '<p>Write the full product description here: purpose, advantages and use.</p><p>Everything on this page is sample content.</p>',
            'specs' => [
                ['label' => 'Panjang', 'label_en' => 'Length', 'value' => '12.000 mm'],
                ['label' => 'Lebar', 'label_en' => 'Width', 'value' => '2.500 mm'],
                ['label' => 'Tinggi', 'label_en' => 'Height', 'value' => '3.500 mm'],
                ['label' => 'Berat kosong', 'label_en' => 'Empty weight', 'value' => '20 ton'],
                ['label' => 'Kecepatan maksimum', 'label_en' => 'Maximum speed', 'value' => '80 km/jam', 'value_en' => '80 km/h'],
            ],
        ], $categories, array_keys($categories));
    }
}
