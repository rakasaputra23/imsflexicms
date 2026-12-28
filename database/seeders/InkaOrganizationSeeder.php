<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Organisasi": banner, menu samping, dan empat tab
 * (Struktur Organisasi, Dewan Komisaris, Direksi, Organ Direksi).
 * Isinya berupa penanda [..] dan kotak foto kosong untuk dilengkapi lewat admin.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=InkaOrganizationSeeder
 */
class InkaOrganizationSeeder extends Seeder
{
    public const SLUG = 'organisasi';

    public function run(): void
    {
        DB::transaction(fn () => $this->createPage());
    }

    private function createPage(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];
        $people = fn ($k, $l) => ['key' => $k, 'label' => $l, 'type' => 'repeater', 'fields' => [
            $f('photo', 'Foto', 'image'),
            $f('name', 'Nama'),
            $f('role', 'Jabatan') + $tr,
        ]];

        $type = SectionType::updateOrCreate(['slug' => 'organization'], [
            'name' => 'Organisasi + Sidebar',
            'description' => 'Menu samping dan tab struktur organisasi, komisaris, direksi, organ direksi',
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

                $f('structure_tab', 'Nama tab struktur') + $tr,
                $f('structure_image', 'Bagan struktur organisasi', 'image'),

                $f('commissioners_tab', 'Nama tab komisaris') + $tr,
                $f('commissioners_updated', 'Keterangan pembaruan komisaris') + $tr,
                $people('commissioners', 'Dewan Komisaris (urutan pertama tampil di atas)'),

                $f('directors_tab', 'Nama tab direksi') + $tr,
                $f('directors_updated', 'Keterangan pembaruan direksi') + $tr,
                $people('directors', 'Direksi (urutan pertama tampil di atas)'),

                $f('organs_tab', 'Nama tab organ direksi') + $tr,
                $f('organs_updated', 'Keterangan pembaruan organ direksi') + $tr,
                $people('organs', 'Organ Direksi (urutan pertama tampil di atas)'),
            ],
            'default_content' => [
                'menu_title' => 'Korporasi', 'menu_items' => [], 'show_instagram' => true,
                'structure_tab' => 'Struktur Organisasi', 'structure_tab_en' => 'Organization Structure',
                'commissioners_tab' => 'Dewan Komisaris', 'commissioners_tab_en' => 'Board of Commissioners',
                'directors_tab' => 'Direksi', 'directors_tab_en' => 'Board of Directors',
                'organs_tab' => 'Organ Direksi', 'organs_tab_en' => 'Directors\' Organs',
                'commissioners' => [], 'directors' => [], 'organs' => [],
            ],
            'version' => 1, 'status' => 'active',
        ]);

        $page = Page::firstOrCreate(['slug' => self::SLUG], [
            'title' => 'Organisasi',
            'status' => Page::PUBLISHED,
            'is_homepage' => false,
            'seo_title' => 'Organisasi - PT INKA Multi Solusi',
            'seo_description' => 'Struktur organisasi, Dewan Komisaris, dan Direksi PT INKA Multi Solusi.',
        ]);

        // Menu "Organisasi" (header dan footer) diarahkan ke halaman ini bila belum diatur admin.
        NavigationItem::where('label', 'Organisasi')->whereNull('page_id')->get()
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
                'title' => 'Organisasi', 'title_en' => 'Organization',
            ],
        ]);

        $person = fn (string $id, string $en) => ['photo' => null, 'name' => '[Nama]', 'role' => $id, 'role_en' => $en];
        $updated = fn (string $key) => [
            $key => 'Diperbarui [isi tanggal]', $key.'_en' => 'Updated [date]',
        ];

        $page->sections()->create([
            'section_type_id' => $type->id, 'name' => 'Organisasi', 'position' => 2,
            'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'large'],
            'content' => $sidebar
                + $updated('commissioners_updated') + $updated('directors_updated') + $updated('organs_updated')
                + [
                    'structure_image' => null,
                    'commissioners' => [
                        $person('Komisaris Utama', 'President Commissioner'),
                        ...array_fill(0, 4, $person('Komisaris', 'Commissioner')),
                    ],
                    'directors' => [
                        $person('Direktur Utama', 'President Director'),
                        ...array_fill(0, 4, $person('Direktur', 'Director')),
                    ],
                    'organs' => array_fill(0, 4, $person('[Jabatan]', '[Position]')),
                ]
                + $type->default_content,
        ]);
    }
}
