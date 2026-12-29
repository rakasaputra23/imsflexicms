<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Keterbukaan Informasi Publik: tiga halaman daftar dokumen.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsPublicInfoSeeder
 */
class ImsPublicInfoSeeder extends Seeder
{
    /** slug => [judul, judul Inggris] */
    private const PAGES = [
        'informasi-publik' => ['Informasi Publik Secara Berkala', 'Periodic Public Information'],
        'informasi-setiap-saat' => ['Informasi Publik Setiap Saat', 'Public Information Available at Any Time'],
        'good-corporate-governance' => ['Good Corporate Governance', 'Good Corporate Governance'],
    ];

    private const DOCUMENTS = [
        'Pedoman Umum Pengadaan Barang dan atau Jasa',
        'Perubahan Pedoman Umum Pengadaan Barang dan atau Jasa',
        'PP PT IMS (2022-2023)',
        'Pedoman Sistem Pelaporan Pelanggaran (Whistleblowing System)',
        'Pedoman Program Pengendalian Gratifikasi',
        'Laporan Manajemen Audited 2022 PT IMS',
        'Laporan Manajemen Audited 2023 PT IMS',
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
            $list = SectionType::updateOrCreate(['slug' => 'document_list'], [
                'name' => 'Daftar Dokumen', 'description' => 'Menu samping, kartu kontak, dan daftar dokumen',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [
                    $f('menu_title', 'Judul menu samping') + $tr,
                    ['key' => 'menu_items', 'label' => 'Menu samping', 'type' => 'repeater', 'fields' => [
                        $f('label', 'Teks menu') + $tr,
                        $f('page', 'Halaman tujuan', 'page'),
                    ]],
                    $f('contact_label', 'Label kartu kontak') + $tr,
                    $f('contact_phone', 'Nomor telepon (kosong = kartu disembunyikan)'),
                    $f('heading', 'Judul daftar') + $tr,
                    ['key' => 'documents', 'label' => 'Dokumen', 'type' => 'repeater', 'fields' => [
                        $f('title', 'Judul dokumen') + $tr + ['required' => true],
                        $f('file', 'File PDF', 'file'),
                        $f('url', 'Atau link dokumen (dipakai jika file kosong)', 'url'),
                    ]],
                ],
                'default_content' => ['menu_title' => 'Informasi', 'menu_items' => [], 'documents' => []],
            ]);
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

            foreach (self::PAGES as $slug => [$title, $en]) {
                $page = Page::firstOrCreate(['slug' => $slug], [
                    'title' => $title, 'status' => Page::PUBLISHED, 'is_homepage' => false,
                    'seo_title' => "$title - PT INKA Multi Solusi",
                ]);

                if (! $page->sections()->exists()) {
                    $docs = $slug === 'informasi-publik'
                        ? array_map(fn ($t) => ['title' => $t, 'file' => null, 'url' => null], self::DOCUMENTS)
                        : [];
                    $rows = [
                        [$banner, 'Banner', ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                            'title' => $title, 'title_en' => $en], 'none'],
                        [$list, 'Dokumen', [
                            'menu_title' => 'Informasi', 'menu_title_en' => 'Information', 'menu_items' => $menu,
                            'contact_label' => 'Hubungi Kami', 'contact_label_en' => 'Contact Us',
                            'contact_phone' => '(0351) 2812105', 'show_instagram' => false, 'instagram_url' => '',
                            'heading' => $title, 'heading_en' => $en, 'documents' => $docs,
                        ], 'large'],
                    ];
                    foreach ($rows as $i => [$type, $name, $content, $padding]) {
                        $page->sections()->create([
                            'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                            'is_visible' => true, 'schema_version' => 1, 'content' => $content,
                            'settings' => ['padding' => $padding],
                        ]);
                    }
                }
            }

            $first = Page::where('slug', 'informasi-publik')->firstOrFail();
            NavigationItem::where('label', 'Keterbukaan Informasi Publik')->whereNull('page_id')
                ->where(fn ($q) => $q->whereNull('url')->orWhereIn('url', ['', '#']))->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $first->id, 'url' => null]));
        });
    }
}
