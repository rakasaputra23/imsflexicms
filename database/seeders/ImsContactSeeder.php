<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Kontak" dan menu Stakeholder Relation.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsContactSeeder
 */
class ImsContactSeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];
        $rep = fn ($k, $l, $fields) => ['key' => $k, 'label' => $l, 'type' => 'repeater', 'fields' => $fields];

        $types = [
            'contact_info' => ['Info Kontak', [
                $f('badge', 'Label kecil') + $tr, $f('heading', 'Judul') + $tr, $f('intro', 'Pengantar', 'textarea') + $tr,
                $rep('blocks', 'Kotak info', [
                    ['key' => 'icon', 'label' => 'Ikon', 'type' => 'select', 'options' => ['lokasi', 'email', 'telepon']],
                    $f('title', 'Judul') + $tr, $f('text', 'Isi (satu baris per data)', 'textarea'),
                ]),
            ]],
            'contact_map' => ['Peta Kontak', [
                $f('word', 'Tulisan besar'), $f('query', 'Alamat / nama tempat di Google Maps'),
            ]],
            'contact_cta' => ['Kartu Ajakan', [
                $rep('cards', 'Kartu', [
                    $f('category', 'Label kategori') + $tr, $f('title', 'Judul') + $tr,
                    $f('button_text', 'Teks tombol') + $tr, $f('button_url', 'URL tombol (kosong = tombol disembunyikan)', 'url'),
                    $f('image', 'Gambar', 'image'),
                ]),
            ]],
        ];

        $address = 'Jalan Raya Surabaya - Madiun Km.161 No.1, Des. Bagi, Kec. Madiun, Madiun, Jawa Timur 63151';
        $box = fn ($icon, $id, $en, $text) => ['icon' => $icon, 'title' => $id, 'title_en' => $en, 'text' => $text];
        $card = fn ($cat, $title, $button) => ['category' => $cat, 'title' => $title, 'button_text' => $button, 'button_url' => null, 'image' => null];

        $content = [
            'contact_info' => [
                'badge' => 'Bagaimana kami dapat membantu Anda?', 'badge_en' => 'How can we help you?',
                'heading' => 'Punya rencana proyek? Hubungi kami!', 'heading_en' => 'Have a project in mind? Contact us!',
                'intro' => 'Kami siap membantu dan menjawab pertanyaan apa pun yang Anda miliki. Kami tunggu kabar Anda.',
                'intro_en' => 'We are ready to help and answer any question you have. We look forward to hearing from you.',
                'blocks' => [
                    $box('lokasi', 'Kantor Pusat', 'Head Office', $address),
                    $box('email', 'Kirim Email', 'Send Email', 'sekretariat@inkamultisolusi.co.id'),
                    $box('telepon', 'Telepon Kami', 'Call Us', "+62 351 2812105\n+62 351 2812256"),
                ],
            ],
            'contact_map' => ['word' => 'kontak', 'query' => 'PT INKA Multi Solusi, '.$address],
            'contact_cta' => ['cards' => [
                $card('Kategori Umum', 'Ada pertanyaan? Hubungi PPID sekarang.', 'Menuju PPID'),
                $card('Kategori Pengadaan', 'Perlu pengadaan? Eproc siap melayani Anda.', 'Menuju Eproc'),
            ]],
        ];

        DB::transaction(function () use ($types, $content) {
            foreach ($types as $slug => [$name, $schema]) {
                SectionType::updateOrCreate(['slug' => $slug], [
                    'name' => $name, 'description' => $name, 'category' => 'Company Profile',
                    'schema' => $schema, 'default_content' => [], 'version' => 1, 'status' => 'active',
                ]);
            }

            $page = Page::firstOrCreate(['slug' => 'kontak'], [
                'title' => 'Kontak', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Kontak - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $rows = ['page_banner' => ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                    'title' => 'Kontak Kami', 'title_en' => 'Contact Us']] + $content;
                $ids = SectionType::whereIn('slug', array_keys($rows))->pluck('id', 'slug');
                $position = 1;
                foreach ($rows as $slug => $data) {
                    $page->sections()->create([
                        'section_type_id' => $ids[$slug], 'name' => $types[$slug][0] ?? 'Banner', 'position' => $position++,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $data, 'settings' => ['padding' => 'none'],
                    ]);
                }
            }

            $this->menu($page);
        });
    }

    private function menu(Page $contact): void
    {
        $items = [['Galeri', 'Gallery'], ['Kontak', 'Contact'], ['Berita', 'News'], ['Prakerin', 'Internship'],
            ['Karir', 'Career'], ['Whistleblowing', 'Whistleblowing']];

        foreach (NavigationItem::where('label', 'Stakeholder Relation')->whereNull('parent_id')->get() as $parent) {
            foreach ($items as $i => [$label, $en]) {
                $item = NavigationItem::firstOrNew([
                    'navigation_menu_id' => $parent->navigation_menu_id, 'parent_id' => $parent->id, 'label' => $label,
                ]);
                $item->fill(['label_en' => $en, 'position' => $i + 1]);
                if (! $item->exists) {
                    $item->fill(['url' => '#', 'is_active' => true]);
                }
                // Tautan yang sudah diatur admin tidak ditimpa.
                if (! $item->page_id && in_array($item->url, [null, '', '#'], true)) {
                    if ($label === 'Kontak') {
                        $item->fill(['page_id' => $contact->id, 'url' => null]);
                    } elseif ($label === 'Berita') {
                        $item->url = '/berita';
                    }
                }
                $item->save();
            }
        }
    }
}
