<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Visi Misi" beserta jenis section "Visi & Misi + Sidebar".
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=InkaVisionMissionSeeder
 */
class InkaVisionMissionSeeder extends Seeder
{
    public const SLUG = 'visi-misi';

    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        $schema = [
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
            $f('image', 'Foto', 'image'),
            $f('image_alt', 'Deskripsi foto (teks alternatif)') + $tr,
            $f('vision_title', 'Judul visi') + $tr,
            $f('vision', 'Isi visi', 'textarea') + $tr,
            $f('mission_title', 'Judul misi') + $tr,
            ['key' => 'missions', 'label' => 'Daftar misi (bernomor otomatis)', 'type' => 'repeater', 'fields' => [
                $f('text', 'Isi misi', 'textarea') + $tr,
            ]],
        ];

        $default = [
            'menu_title' => 'Korporasi', 'menu_items' => [], 'contact_label' => 'Hubungi Kami', 'contact_phone' => '',
            'show_instagram' => true, 'instagram_url' => '', 'intro' => '', 'image' => null, 'image_alt' => '',
            'vision_title' => 'Visi', 'vision_title_en' => 'Vision', 'vision' => '',
            'mission_title' => 'Misi', 'mission_title_en' => 'Mission', 'missions' => [],
        ];

        DB::transaction(function () use ($schema, $default) {
            $type = SectionType::updateOrCreate(['slug' => 'vision_mission'], [
                'name' => 'Visi & Misi + Sidebar',
                'description' => 'Menu samping, kartu kontak, mini Instagram, paragraf pembuka, foto, visi, dan daftar misi',
                'category' => 'Company Profile', 'schema' => $schema, 'default_content' => $default,
                'version' => 1, 'status' => 'active',
            ]);

            $page = Page::firstOrCreate(['slug' => self::SLUG], [
                'title' => 'Visi Misi',
                'status' => Page::PUBLISHED,
                'is_homepage' => false,
                'seo_title' => 'Visi & Misi - PT INKA Multi Solusi',
                'seo_description' => 'Visi dan misi perusahaan.',
            ]);

            if (! $page->sections()->exists()) {
                $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

                $page->sections()->create([
                    'section_type_id' => $banner->id, 'name' => 'Banner', 'position' => 1,
                    'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'none'],
                    'content' => [
                        // Pakai foto banner halaman Tentang bila admin sudah mengunggahnya.
                        'image' => $this->aboutContent('page_banner')['image'] ?? null,
                        'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Visi & Misi', 'title_en' => 'Vision & Mission',
                    ],
                ]);

                $page->sections()->create([
                    'section_type_id' => $type->id, 'name' => 'Visi & Misi', 'position' => 2,
                    'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'large'],
                    'content' => $this->content(),
                ]);
            }

            $this->replaceOldContent($page, $type);

            // Menu "Visi Misi" (header dan footer) diarahkan ke halaman ini bila belum diatur admin.
            NavigationItem::where('label', 'Visi Misi')
                ->whereNull('page_id')
                ->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }

    /** Isi section tertentu pada halaman Tentang (termasuk perubahan admin). */
    private function aboutContent(string $typeSlug): array
    {
        $section = PageSection::whereHas('type', fn ($q) => $q->where('slug', $typeSlug))
            ->whereHas('page', fn ($q) => $q->where('slug', InkaAboutSeeder::SLUG))
            ->first();

        return $section?->content ?? [];
    }

    /** Sidebar mengikuti halaman Tentang; visi misi berupa penanda isian. */
    private function content(): array
    {
        $sidebarKeys = array_flip([
            'menu_title', 'menu_title_en', 'menu_items', 'contact_label', 'contact_label_en',
            'contact_phone', 'show_instagram', 'instagram_url',
        ]);
        $sidebar = array_intersect_key($this->aboutContent('content_sidebar') + InkaAboutSeeder::sidebarContent(), $sidebarKeys);

        $mission = fn (string $id, string $en) => ['text' => $id, 'text_en' => $en];

        return $sidebar + self::placeholders();
    }

    /** Penanda isian; lengkapi lewat admin dengan data resmi perusahaan. */
    private static function placeholders(): array
    {
        $mission = fn (int $n) => ['text' => "[Isi misi {$n}]", 'text_en' => "[Mission {$n}]"];

        return [
            'intro' => '[Isi paragraf pembuka tentang komitmen perusahaan.]',
            'intro_en' => '[Opening paragraph about the company commitment.]',
            'image' => null,
            'image_alt' => '', 'image_alt_en' => '',
            'vision_title' => 'Visi', 'vision_title_en' => 'Vision',
            'vision' => '[Isi visi perusahaan.]',
            'vision_en' => '[Company vision.]',
            'mission_title' => 'Misi', 'mission_title_en' => 'Mission',
            'missions' => array_map($mission, [1, 2, 3, 4]),
        ];
    }

    /**
     * Ganti isi bawaan lama (milik INKA) pada database yang sudah pernah di-seed.
     * Hanya bagian yang masih sama dengan bawaan lama; isian admin tidak disentuh.
     */
    private function replaceOldContent(Page $page, SectionType $type): void
    {
        $new = self::placeholders();

        foreach ($page->sections()->where('section_type_id', $type->id)->get() as $section) {
            $c = $section->content ?? [];

            foreach ([
                'intro' => 'PT INKA (Persero) berkomitmen',
                'intro_en' => 'PT INKA (Persero) is committed',
                'vision' => 'Solusi manufaktur perkeretaapian yang berkelanjutan.',
                'vision_en' => 'A sustainable railway manufacturing solution.',
            ] as $key => $old) {
                if (str_starts_with((string) ($c[$key] ?? ''), $old)) {
                    $c[$key] = $new[$key];
                }
            }

            $first = array_values((array) ($c['missions'] ?? []))[0]['text'] ?? '';
            if (str_starts_with($first, 'Berperan dalam integrasi ekosistem')) {
                $c['missions'] = $new['missions'];
            }

            $image = $c['image'] ?? null;
            $image = is_array($image) ? reset($image) : $image;
            if ($image === 'sections/visi-misi/visi-misi.jpg') {
                $c['image'] = null;
                $c['image_alt'] = $c['image_alt_en'] = '';
            }

            $section->update(['content' => $c]);
        }
    }
}
