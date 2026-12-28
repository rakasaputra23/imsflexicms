<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Anak Perusahaan" dan perapian menu Korporasi menjadi 4 item.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=InkaSubsidiarySeeder
 */
class InkaSubsidiarySeeder extends Seeder
{
    public const SLUG = 'anak-perusahaan';

    private const REMOVED = ['Kinerja Perusahaan', 'Good Corporate Governance'];

    public function run(): void
    {
        DB::transaction(function () {
            $this->trimMenus();
            $this->createPage();
        });
    }

    private function trimMenus(): void
    {
        NavigationItem::whereIn('label', self::REMOVED)->delete();

        // Menu samping pada halaman yang sudah ada ikut dirapikan.
        foreach (PageSection::all() as $section) {
            $content = $section->content ?? [];
            if (empty($content['menu_items'])) {
                continue;
            }
            $content['menu_items'] = array_values(array_filter(
                (array) $content['menu_items'],
                fn ($item) => ! in_array($item['label'] ?? '', self::REMOVED, true),
            ));
            $section->update(['content' => $content]);
        }
    }

    private function createPage(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];
        $people = fn ($k, $l) => ['key' => $k, 'label' => $l, 'type' => 'repeater', 'fields' => [
            $f('role', 'Jabatan'), $f('name', 'Nama'),
        ]];

        $type = SectionType::updateOrCreate(['slug' => 'subsidiaries'], [
            'name' => 'Anak Perusahaan + Sidebar',
            'description' => 'Menu samping dan daftar anak perusahaan (logo, profil, komisaris, direksi)',
            'category' => 'Company Profile',
            'schema' => [
                $f('menu_title', 'Judul menu samping') + $tr,
                ['key' => 'menu_items', 'label' => 'Menu samping', 'type' => 'repeater', 'fields' => [
                    $f('label', 'Teks menu') + $tr,
                    $f('page', 'Halaman tujuan (kosong = tidak ada tautan)', 'page'),
                ]],
                $f('contact_label', 'Label kartu kontak') + $tr,
                $f('contact_phone', 'Nomor telepon (kosong = kartu disembunyikan)'),
                $f('show_instagram', 'Tampilkan mini Instagram', 'boolean'),
                $f('instagram_url', 'Link profil Instagram', 'url'),
                $f('intro', 'Paragraf pembuka', 'textarea') + $tr,
                ['key' => 'companies', 'label' => 'Anak perusahaan', 'type' => 'repeater', 'fields' => [
                    $f('name', 'Nama perusahaan'),
                    $f('logo', 'Logo', 'image'),
                    $f('body', 'Profil', 'richtext') + $tr,
                    $people('komisaris', 'Dewan Komisaris'),
                    $people('direksi', 'Direksi'),
                ]],
            ],
            'default_content' => ['menu_title' => 'Korporasi', 'menu_items' => [], 'show_instagram' => true, 'companies' => []],
            'version' => 1, 'status' => 'active',
        ]);

        $page = Page::firstOrCreate(['slug' => self::SLUG], [
            'title' => 'Anak Perusahaan',
            'status' => Page::PUBLISHED,
            'is_homepage' => false,
            'seo_title' => 'Anak Perusahaan - PT INKA Multi Solusi',
            'seo_description' => 'Anak perusahaan PT INKA Multi Solusi.',
        ]);

        NavigationItem::where('label', 'Anak Perusahaan')->whereNull('page_id')->get()
            ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));

        if ($page->sections()->exists()) {
            return;
        }

        // Menu samping dan kontak mengikuti halaman Tentang (termasuk perubahan admin).
        $about = PageSection::whereHas('type', fn ($q) => $q->where('slug', 'content_sidebar'))
            ->whereHas('page', fn ($q) => $q->where('slug', InkaAboutSeeder::SLUG))
            ->first();
        $sidebar = array_intersect_key(($about?->content ?? []) + InkaAboutSeeder::sidebarContent(), array_flip([
            'menu_title', 'menu_title_en', 'menu_items', 'contact_label', 'contact_label_en',
            'contact_phone', 'show_instagram', 'instagram_url',
        ]));

        $page->sections()->create([
            'section_type_id' => SectionType::where('slug', 'page_banner')->value('id'),
            'name' => 'Banner', 'position' => 1, 'is_visible' => true, 'schema_version' => 1,
            'settings' => ['padding' => 'none'],
            'content' => [
                'image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                'title' => 'Anak Perusahaan', 'title_en' => 'Subsidiaries',
            ],
        ]);

        $page->sections()->create([
            'section_type_id' => $type->id, 'name' => 'Daftar Anak Perusahaan', 'position' => 2,
            'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'large'],
            'content' => $sidebar + [
                'intro' => 'PT INKA Multi Solusi memiliki anak perusahaan yaitu PT INKA Multi Solusi Trading dan PT INKA Multi Solusi Consulting.',
                'intro_en' => 'PT INKA Multi Solusi has subsidiaries, namely PT INKA Multi Solusi Trading and PT INKA Multi Solusi Consulting.',
                'companies' => [
                    [
                        'name' => 'PT INKA Multi Solusi Trading', 'logo' => null,
                        'body' => '<p>PT INKA Multi Solusi Trading (IMST) bergerak di bidang perdagangan, dengan fokus pengadaan komponen mekanik dan elektrik, terutama untuk industri perkeretaapian serta komponen industri lainnya.</p><p>Kepemilikan saham: PT INKA Multi Solusi 95% dan Perkumpulan Keluarga Besar INKA 5%. PT INKA Multi Solusi Service telah bergabung ke dalam IMST.</p><p>Alamat: Jl. Ring Road Barat, Ngegong, Manguharjo, Kota Madiun, Jawa Timur 63125.</p>',
                        'body_en' => '<p>PT INKA Multi Solusi Trading (IMST) is a trading company focused on procuring mechanical and electrical components, mainly for the railway industry as well as other industrial components.</p><p>Shareholders: PT INKA Multi Solusi 95% and Perkumpulan Keluarga Besar INKA 5%. PT INKA Multi Solusi Service has merged into IMST.</p><p>Address: Jl. Ring Road Barat, Ngegong, Manguharjo, Madiun, East Java 63125.</p>',
                        'komisaris' => [], 'direksi' => [],
                    ],
                    [
                        'name' => 'PT INKA Multi Solusi Consulting', 'logo' => null,
                        'body' => '<p>PT INKA Multi Solusi Consulting (IMSC) berdiri pada 22 Maret 2017 dan bergerak di bidang konsultansi, rancang bangun, perekayasaan, distribusi, serta pemeliharaan perkeretaapian.</p><p>Kepemilikan saham: PT INKA Multi Solusi 90% dan sisanya Perkumpulan Keluarga Besar INKA.</p>',
                        'body_en' => '<p>PT INKA Multi Solusi Consulting (IMSC) was established on 22 March 2017 and works in railway consultancy, design, engineering, distribution and maintenance.</p><p>Shareholders: PT INKA Multi Solusi 90%, with the remainder held by Perkumpulan Keluarga Besar INKA.</p>',
                        'komisaris' => [], 'direksi' => [],
                    ],
                ],
            ],
        ]);
    }
}
