<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Tentang IMS" beserta jenis section yang dipakainya.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=InkaAboutSeeder
 */
class InkaAboutSeeder extends Seeder
{
    public const SLUG = 'tentang-ims';

    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        $types = [
            'page_banner' => ['Banner Halaman', 'Foto latar dengan label kecil dan judul halaman, tepi bawah bergelombang', [
                $f('image', 'Foto latar', 'image'),
                $f('label', 'Label kecil (mis. nama perusahaan)') + $tr,
                $f('title', 'Judul halaman', 'text') + $tr + ['required' => true],
            ], ['label' => 'PT INKA MULTI SOLUSI', 'title' => 'Judul Halaman']],

            'content_sidebar' => ['Konten + Sidebar', 'Menu samping, kartu kontak, mini Instagram, dan isi halaman (teks kaya)', [
                $f('menu_title', 'Judul menu samping') + $tr,
                ['key' => 'menu_items', 'label' => 'Menu samping', 'type' => 'repeater', 'fields' => [
                    $f('label', 'Teks menu') + $tr,
                    $f('page', 'Halaman tujuan (kosong = tidak ada tautan)', 'page'),
                ]],
                $f('contact_label', 'Label kartu kontak') + $tr,
                $f('contact_phone', 'Nomor telepon (kosong = kartu disembunyikan)'),
                $f('show_instagram', 'Tampilkan mini Instagram', 'boolean'),
                $f('instagram_url', 'Link profil Instagram', 'url'),
                $f('body', 'Isi halaman (gunakan Heading 2 untuk judul bagian)', 'richtext') + $tr,
            ], ['menu_title' => 'Korporasi', 'menu_items' => [], 'contact_label' => 'Hubungi Kami', 'contact_phone' => '',
                'show_instagram' => true, 'instagram_url' => '', 'body' => '']],

            'media_block' => ['Gambar + Teks', 'Judul tengah, gambar besar (mis. logo atau diagram alur), dan teks penjelasan opsional', [
                $f('heading', 'Judul (tengah)') + $tr,
                $f('image', 'Gambar', 'image'),
                ['key' => 'image_width', 'label' => 'Lebar gambar', 'type' => 'select', 'options' => ['sedang', 'penuh']],
                $f('caption', 'Keterangan gambar (opsional)') + $tr,
                $f('body', 'Teks penjelasan (opsional)', 'richtext') + $tr,
            ], ['heading' => '', 'image_width' => 'penuh', 'body' => '']],

            'rich_text' => ['Teks Kaya', 'Judul dan teks bebas (heading, daftar, tautan)', [
                $f('heading', 'Judul (opsional)') + $tr,
                ['key' => 'align', 'label' => 'Posisi teks', 'type' => 'select', 'options' => ['kiri', 'tengah']],
                $f('body', 'Isi', 'richtext') + $tr,
            ], ['heading' => '', 'align' => 'kiri', 'body' => '']],
        ];

        DB::transaction(function () use ($types) {
            foreach ($types as $slug => [$name, $desc, $schema, $default]) {
                SectionType::updateOrCreate(['slug' => $slug], [
                    'name' => $name, 'description' => $desc, 'category' => 'Company Profile',
                    'schema' => $schema, 'default_content' => $default, 'version' => 1, 'status' => 'active',
                ]);
            }

            $page = Page::firstOrCreate(['slug' => self::SLUG], [
                'title' => 'Tentang IMS',
                'status' => Page::PUBLISHED,
                'is_homepage' => false,
                'seo_title' => 'Tentang IMS - PT INKA Multi Solusi',
                'seo_description' => 'Profil, maksud dan tujuan, bidang usaha, dan sejarah PT INKA Multi Solusi.',
            ]);

            if (! $page->sections()->exists()) {
                $ids = SectionType::whereIn('slug', array_keys($types))->pluck('id', 'slug');

                $rows = [
                    ['page_banner', 'Banner', [
                        'image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Tentang IMS', 'title_en' => 'About IMS',
                    ], ['padding' => 'none']],

                    ['content_sidebar', 'Profil Perusahaan', self::sidebarContent(), ['padding' => 'large']],

                    ['media_block', 'Logo Perusahaan', [
                        'heading' => 'Logo Perusahaan', 'heading_en' => 'Company Logo',
                        'image' => null, 'image_width' => 'sedang',
                        'body' => self::logoText(),
                    ], ['padding' => 'medium', 'alignment' => 'center']],

                    ['media_block', 'Alur Proses Produksi', [
                        'heading' => 'Alur Proses Produksi Secara Umum', 'heading_en' => 'General Production Process Flow',
                        'image' => null, 'image_width' => 'penuh', 'body' => '',
                    ], ['padding' => 'large', 'alignment' => 'center']],
                ];

                foreach ($rows as $i => [$slug, $name, $content, $settings]) {
                    $page->sections()->create([
                        'section_type_id' => $ids[$slug], 'name' => $name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => $settings,
                    ]);
                }
            }

            // Data lama (menu samping berisi 'url'): ubah menjadi pilihan halaman berdasarkan slug nama menu.
            foreach (\App\Models\PageSection::where('section_type_id', SectionType::where('slug', 'content_sidebar')->value('id'))->get() as $sec) {
                $c = $sec->content ?? [];
                $c['menu_items'] = array_map(function ($it) {
                    if (is_array($it) && ! array_key_exists('page', $it)) {
                        $it['page'] = \Illuminate\Support\Str::slug($it['label'] ?? '');
                        unset($it['url']);
                    }

                    return $it;
                }, (array) ($c['menu_items'] ?? []));
                $sec->update(['content' => $c]);
            }

            // Menu "Tentang IMS" (header dan footer) diarahkan ke halaman ini bila belum diatur admin.
            NavigationItem::where('label', 'Tentang IMS')
                ->whereNull('page_id')
                ->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }

    private static function sidebarContent(): array
    {
        $item = fn (string $id, string $en, ?string $page = null) => ['label' => $id, 'label_en' => $en, 'page' => $page];

        return [
            'menu_title' => 'Korporasi', 'menu_title_en' => 'Corporate',
            'menu_items' => [
                $item('Tentang IMS', 'About IMS', self::SLUG),
                $item('Visi Misi', 'Vision & Mission', 'visi-misi'),
                $item('Kinerja Perusahaan', 'Company Performance', 'kinerja-perusahaan'),
                $item('Anak Perusahaan', 'Subsidiaries', 'anak-perusahaan'),
                $item('Good Corporate Governance', 'Good Corporate Governance', 'good-corporate-governance'),
                $item('Organisasi', 'Organization', 'organisasi'),
            ],
            'contact_label' => 'Hubungi Kami', 'contact_label_en' => 'Contact Us',
            'contact_phone' => '(0351) 2812105',
            'show_instagram' => true,
            'instagram_url' => 'https://www.instagram.com/ptinkamultisolusi/',
            'body' => self::bodyText(),
        ];
    }

    /**
     * Isi awal halaman. Bagian yang berisi data hukum/keuangan sengaja diberi penanda [isi ...]
     * agar admin melengkapinya dari dokumen resmi perusahaan, bukan diisi dengan angka karangan.
     */
    private static function bodyText(): string
    {
        return <<<'HTML'
<h2>Profil Perusahaan</h2>
<p>PT INKA Multi Solusi (IMS) adalah anak perusahaan PT Industri Kereta Api (Persero) yang berkedudukan di Madiun, Jawa Timur. IMS bergerak untuk mendukung bisnis perkeretaapian dan transportasi perkotaan, dengan visi menjadi perusahaan kelas dunia di bidang tersebut.</p>
<h2>Maksud dan Tujuan</h2>
<p>[Isi maksud dan tujuan pendirian perusahaan sesuai Anggaran Dasar.]</p>
<h2>Status Perusahaan</h2>
<p>[Isi status badan hukum perusahaan.]</p>
<h2>Kepemilikan</h2>
<ol>
<li>[Pemegang saham dan persentase kepemilikan.]</li>
</ol>
<h2>Permodalan Perusahaan</h2>
<p>[Isi modal dasar, modal ditempatkan, dan modal disetor sesuai akta terakhir.]</p>
<h2>Dasar Hukum Pendirian dan Perubahan Terakhir</h2>
<p>[Isi nomor dan tanggal akta pendirian serta akta perubahan terakhir.]</p>
<h2>Bidang Usaha</h2>
<ol>
<li>[Bidang usaha 1]</li>
<li>[Bidang usaha 2]</li>
<li>[Bidang usaha 3]</li>
</ol>
<h2>Sejarah Perusahaan</h2>
<p>Kantor pusat IMS berada di Jalan Raya Surabaya - Madiun Km.161 No.1, Desa Bagi, Kecamatan Madiun, Madiun, Jawa Timur 63151.</p>
<p>[Lengkapi sejarah berdirinya perusahaan dan perkembangannya.]</p>
<p><a href="#">Katalog Produk PT INKA Multi Solusi</a></p>
<p><a href="#">Profil Perusahaan PT INKA Multi Solusi</a></p>
HTML;
    }

    private static function logoText(): string
    {
        return <<<'HTML'
<p>Logo PT INKA Multi Solusi memiliki makna:</p>
<ul>
<li><strong>[Elemen logo 1]</strong>, [jelaskan maknanya].</li>
<li><strong>[Elemen logo 2]</strong>, [jelaskan maknanya].</li>
</ul>
<p>Warna logo:</p>
<ul>
<li><strong>Warna merah</strong>, [makna warna merah].</li>
<li><strong>Warna hitam</strong>, [makna warna hitam].</li>
</ul>
HTML;
    }
}
