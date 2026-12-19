<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\News;
use App\Models\Page;
use App\Models\SectionType;
use App\Models\SiteSetting;
use App\Models\Theme;
use App\Models\User;
use App\Sections\ThemeStyles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seeder aman dijalankan ulang: data yang sudah diubah admin (halaman, berita, pengaturan situs)
 * tidak ditimpa. Hasil akhirnya: beranda publik langsung berisi tampilan seperti website INKA Multi Solusi.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedTheme();
        $this->seedSectionTypes();
        $home = $this->seedHomePage();
        $this->seedMenus($home);
        $this->seedSiteSettings();
        $this->seedNews();
        $this->seedHomeSections($home);
    }

    private function seedAdmin(): void
    {
        // Akun administrator awal. Di production password WAJIB diisi lewat ADMIN_PASSWORD
        // (jika kosong dibuat acak dan ditampilkan sekali); default 'password' hanya untuk lokal.
        $email = env('ADMIN_EMAIL', 'admin@flexicms.test');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            if (app()->isProduction()) {
                $password = Str::password(20);
                $this->command?->warn("Password admin acak untuk {$email}: {$password} (catat sekarang, tidak ditampilkan lagi)");
            } else {
                $password = 'password';
            }
        }

        $admin = User::firstOrNew(['email' => $email]);
        // Password akun yang sudah ada tidak ditimpa saat seeder dijalankan ulang.
        if (! $admin->exists || env('ADMIN_PASSWORD')) {
            $admin->password = Hash::make($password);
        }
        $admin->name = $admin->name ?: 'Administrator';
        $admin->save();
    }

    private function seedTheme(): void
    {
        $theme = Theme::firstOrCreate(['name' => 'Default'], ['is_active' => true]);

        $groups = [
            'colors' => ['primary', 'primary_dark', 'secondary', 'background', 'surface', 'text', 'accent', 'dark'],
            'typography' => ['heading_font', 'body_font'],
            'layout' => ['container_width', 'section_spacing', 'border_radius'],
        ];

        // Tema merah INKA (updateOrCreate agar database lama ikut berganti dari indigo ke merah).
        foreach (ThemeStyles::DEFAULTS as $key => $value) {
            $group = collect($groups)->search(fn ($keys) => in_array($key, $keys, true)) ?: 'layout';
            $theme->settings()->updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        }
    }

    private function seedSectionTypes(): void
    {
        $text = fn ($k, $l, $t = 'text', $req = false) => ['key' => $k, 'label' => $l, 'type' => $t, 'required' => $req];

        // Section type bawaan lama (hanya dibuat jika belum ada)
        $legacy = [
            ['Hero', 'hero', 'Banner utama', [
                $text('heading', 'Heading', 'text', true), $text('description', 'Description', 'textarea'),
                $text('button_text', 'Teks tombol'), $text('button_url', 'URL tombol', 'url'),
                $text('alignment', 'Alignment', 'alignment'),
            ], ['heading' => 'Building a Better Future', 'description' => '', 'alignment' => 'center']],
            ['About', 'about', 'Tentang perusahaan', [
                $text('heading', 'Heading', 'text', true), $text('description', 'Description', 'textarea'),
                $text('image', 'Gambar', 'image'),
            ], ['heading' => 'Tentang Kami']],
            ['Services', 'services', 'Daftar layanan', [
                $text('heading', 'Heading', 'text', true), $text('description', 'Description', 'textarea'),
                ['key' => 'items', 'label' => 'Layanan', 'type' => 'repeater', 'required' => false, 'fields' => [
                    $text('title', 'Judul', 'text', true), $text('description', 'Deskripsi', 'textarea'),
                ]],
            ], ['heading' => 'Layanan', 'items' => []]],
            ['Our Partners', 'partners', 'Logo mitra', [
                $text('heading', 'Heading', 'text', true), $text('description', 'Description', 'textarea'),
                ['key' => 'partners', 'label' => 'Partners', 'type' => 'repeater', 'required' => false, 'fields' => [
                    $text('name', 'Partner Name', 'text', true), $text('logo', 'Partner Logo', 'image'),
                    $text('website_url', 'Website URL', 'url'),
                ]],
            ], ['heading' => 'Our Partners', 'partners' => []]],
        ];
        foreach ($legacy as [$name, $slug, $desc, $schema, $default]) {
            SectionType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $desc, 'category' => 'General',
                'schema' => $schema, 'default_content' => $default, 'version' => 1, 'status' => 'active',
            ]);
        }

        // Field 'translatable' => true otomatis membuat pasangan isian English (key_en).
        $tr = ['translatable' => true];

        $new = [
            ['Hero Slider', 'hero_slider', 'Slider foto penuh dengan kotak tagline dan ikon kategori produk', [
                ['key' => 'slides', 'label' => 'Slide', 'type' => 'repeater', 'fields' => [
                    $text('image', 'Foto slide', 'image'),
                    $text('tagline', 'Tagline', 'textarea') + $tr,
                ]],
                ['key' => 'categories', 'label' => 'Ikon kategori (strip bawah)', 'type' => 'repeater', 'fields' => [
                    $text('icon', 'Ikon', 'image'),
                    $text('label', 'Label') + $tr,
                    $text('url', 'URL', 'url'),
                ]],
                $text('autoplay_seconds', 'Autoplay (detik, 0 = mati)', 'number'),
            ], ['slides' => [], 'categories' => [], 'autoplay_seconds' => 6]],

            ['Product Showcase', 'product_showcase', 'Daftar produk bergambar selang-seling', [
                $text('heading', 'Label judul (mis. Produk)') + $tr,
                ['key' => 'items', 'label' => 'Produk', 'type' => 'repeater', 'fields' => [
                    $text('title', 'Nama produk', 'text', true) + $tr,
                    $text('image', 'Gambar', 'image'),
                    $text('url', 'URL Selengkapnya', 'url'),
                    ['key' => 'layout', 'label' => 'Posisi gambar (kosong = selang-seling)', 'type' => 'select',
                        'options' => ['kiri', 'kanan', 'tengah']],
                ]],
            ], ['heading' => 'Produk', 'items' => []]],

            ['Berita & Galeri', 'news_list', 'Berita terbaru (otomatis dari menu Berita) dengan kolom galeri', [
                $text('heading', 'Judul kolom berita') + $tr,
                $text('limit', 'Jumlah berita ditampilkan', 'number'),
                $text('show_gallery', 'Tampilkan kolom galeri', 'boolean'),
                $text('gallery_heading', 'Judul kolom galeri') + $tr,
                $text('gallery', 'Foto galeri', 'gallery'),
            ], ['heading' => 'Berita', 'limit' => 4, 'show_gallery' => true, 'gallery_heading' => 'Galeri', 'gallery' => []]],

            ['Gallery', 'gallery', 'Grid foto', [
                $text('heading', 'Heading') + $tr,
                $text('images', 'Foto', 'gallery'),
            ], ['heading' => 'Galeri', 'images' => []]],
        ];
        foreach ($new as [$name, $slug, $desc, $schema, $default]) {
            SectionType::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $desc, 'category' => 'Company Profile',
                'schema' => $schema, 'default_content' => $default, 'version' => 1, 'status' => 'active',
            ]);
        }
    }

    private function seedHomePage(): Page
    {
        // Perbaikan: seeder lama memakai slug '/', yang ditolak validasi dan tidak cocok dengan route.
        Page::where('slug', '/')->update(['slug' => 'beranda']);

        $home = Page::firstOrCreate(['slug' => 'beranda'], [
            'title' => 'Beranda',
            'status' => Page::PUBLISHED,
            'is_homepage' => true,
            'seo_title' => 'PT INKA Multi Solusi',
            'seo_description' => 'PT INKA Multi Solusi — to be a world class company of railways and urban transportation.',
        ]);

        // Pastikan hanya ada satu homepage dan sudah tayang.
        if (! $home->is_homepage || $home->status !== Page::PUBLISHED) {
            $home->update(['is_homepage' => true, 'status' => Page::PUBLISHED]);
        }

        return $home;
    }

    private function seedMenus(Page $home): void
    {
        $header = NavigationMenu::firstOrCreate(['slug' => 'main'], [
            'name' => 'Menu Utama', 'location' => 'header', 'is_active' => true,
        ]);
        $footer = NavigationMenu::firstOrCreate(['slug' => 'footer'], [
            'name' => 'Menu Footer', 'location' => 'footer', 'is_active' => true,
        ]);

        $add = function (NavigationMenu $menu, ?NavigationItem $parent, int $pos, string $label, ?string $en, ?int $pageId = null) {
            return NavigationItem::updateOrCreate(
                ['navigation_menu_id' => $menu->id, 'parent_id' => $parent?->id, 'label' => $label],
                ['label_en' => $en, 'page_id' => $pageId, 'url' => $pageId ? null : '#', 'position' => $pos, 'is_active' => true],
            );
        };

        $corporate = [['Tentang IMS', 'About IMS'], ['Visi Misi', 'Vision & Mission'], ['Kinerja Perusahaan', 'Company Performance'],
            ['Anak Perusahaan', 'Subsidiaries'], ['Organisasi', 'Organization']];
        $products = [['Lokomotif', 'Locomotive'], ['Kereta Penumpang', 'Passenger Train'], ['Kereta Berpenggerak', 'Self-Propelled Train'],
            ['Gerbong Barang', 'Freight Wagon'], ['Kereta Khusus', 'Special Train'], ['Produk Pengembangan', 'Development Products']];
        $stakeholder = [['Galeri', 'Gallery'], ['Kontak', 'Contact']];

        // Header — sub-menu diisi dari daftar di footer dan ikon kategori website asli; URL diisi admin.
        $add($header, null, 1, 'Beranda', 'Home', $home->id);
        foreach ([
            [2, 'Korporasi', 'Corporate', $corporate],
            [3, 'Produk', 'Products', $products],
            [4, 'Stakeholder Relation', 'Stakeholder Relation', $stakeholder],
        ] as [$pos, $label, $en, $kids]) {
            $parent = $add($header, null, $pos, $label, $en);
            foreach ($kids as $i => [$kl, $ke]) {
                $add($header, $parent, $i + 1, $kl, $ke);
            }
        }
        $add($header, null, 5, 'Keterbukaan Informasi Publik', 'Public Information Disclosure');
        $add($header, null, 6, 'Mitra Pertashop', 'Pertashop Partner');

        // Footer — tiga kolom seperti website asli
        foreach ([
            [1, 'Korporasi', 'Corporate', $corporate],
            [2, 'Produk', 'Products', array_slice($products, 0, 2)],
            [3, 'Stakeholder Relation', 'Stakeholder Relation', $stakeholder],
        ] as [$pos, $label, $en, $kids]) {
            $parent = $add($footer, null, $pos, $label, $en);
            foreach ($kids as $i => [$kl, $ke]) {
                $add($footer, $parent, $i + 1, $kl, $ke);
            }
        }
    }

    private function seedSiteSettings(): void
    {
        $defaults = [
            'footer_copyright' => '© PT. INKA Multi Solusi All Rights Reserved 2021',
            // Placeholder berupa URL valid (form admin memvalidasi URL); admin mengganti dengan akun asli.
            'social_facebook' => 'https://facebook.com', 'social_twitter' => 'https://x.com',
            'social_instagram' => 'https://instagram.com', 'social_linkedin' => 'https://linkedin.com',
            'office_title' => 'PT. INKA Multi Solusi Kantor Pusat',
            'office_address' => 'Jalan Raya Surabaya - Madiun Km.161 No.1, Des. Bagi, Kec. Madiun, Madiun, Jawa Timur 63151',
            'office_phone' => '+62 3512812105 / +62 351 2812256',
            'office_email' => 'sekretariat@inkamultisolusi.co.id',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function seedNews(): void
    {
        if (News::query()->exists()) {
            return;
        }

        $items = [
            ['2025-12-10', 'PT INKA Multi Solusi Berpartisipasi dalam Gerakan Penanaman Pohon HMPI 2025 Kabupaten Madiun',
                'Madiun, 10 Desember 2025 — PT INKA Multi Solusi (IMS) turut hadir dan berpartisipasi dalam kegiatan'],
            ['2025-11-14', 'PENGUMUMAN WASPADA PENIPUAN MENGATASNAMAKAN PT INKA MULTI SOLUSI',
                'Madiun, 14 November 2025 — PT INKA Multi Solusi menghimbau kepada vendor, mitra kerja, maupun pihak mana pun untuk berhati-hati terh…'],
            ['2025-03-25', 'Kegiatan Bakti Sosial PT INKA Multi Solusi dalam Agenda Bulan Ramadhan 1446 Hijriah',
                'Dalam rangka bulan suci Ramadhan 1446 Hijriah, PT INKA Multi Solusi kembali melaksanakan serangkaian kegiatan sosial yang bertujuan untuk memberik…'],
            ['2025-01-22', 'Sharing Session dan Diskusi "Daya Saing PT IMS Untuk Meningkatkan Sustainability Bisnis"',
                'Pada hari Senin, 20 Januari 2025 bertempat di INKA Training Center Kuwiran Kabupaten Madiun, PT INKA Multi Solusi (PT IMS) menyelenggarakan Sharing Session dan Diskusi den…'],
        ];

        foreach ($items as [$date, $title, $excerpt]) {
            News::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => $excerpt,
                'body' => '<p>'.e($excerpt).'</p>',
                'status' => News::PUBLISHED,
                'published_at' => $date.' 08:00:00',
            ]);
        }
    }

    private function seedHomeSections(Page $home): void
    {
        // Hanya mengisi beranda yang masih kosong; susunan buatan admin tidak ditimpa.
        if ($home->sections()->exists()) {
            return;
        }

        $types = SectionType::pluck('id', 'slug');

        $tagline = "To be a world class\ncompany of railways\nand urban transportation";
        $cats = [
            ['Lokomotif', 'Locomotive'], ['Kereta Penumpang', 'Passenger Train'], ['Kereta Berpenggerak', 'Self-Propelled Train'],
            ['Gerbong Barang', 'Freight Wagon'], ['Kereta Khusus', 'Special Train'], ['Produk Pengembangan', 'Development Products'],
        ];

        $rows = [
            ['hero_slider', 'Hero slider', [
                'slides' => [['image' => null, 'tagline' => $tagline, 'tagline_en' => $tagline]],
                'categories' => array_map(fn ($c) => ['icon' => null, 'label' => $c[0], 'label_en' => $c[1], 'url' => '#'], $cats),
                'autoplay_seconds' => 6,
            ], ['padding' => 'none']],

            ['product_showcase', 'Produk', [
                'heading' => 'Produk', 'heading_en' => 'Products',
                'items' => [
                    ['title' => 'Pertashop', 'image' => null, 'url' => '#', 'layout' => 'kanan'],
                    ['title' => 'Kereta Kedinasan', 'title_en' => 'Service Train', 'image' => null, 'url' => '#', 'layout' => 'kiri'],
                    ['title' => 'Track Motor Car', 'image' => null, 'url' => '#', 'layout' => 'tengah'],
                ],
            ], ['padding' => 'large']],

            ['news_list', 'Berita & Galeri', [
                'heading' => 'Berita', 'heading_en' => 'News', 'limit' => 4,
                'show_gallery' => true, 'gallery_heading' => 'Galeri', 'gallery_heading_en' => 'Gallery', 'gallery' => [],
            ], ['padding' => 'large']],
        ];

        foreach ($rows as $i => [$slug, $name, $content, $settings]) {
            $home->sections()->create([
                'section_type_id' => $types[$slug], 'name' => $name, 'position' => $i + 1,
                'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => $settings,
            ]);
        }
    }
}
