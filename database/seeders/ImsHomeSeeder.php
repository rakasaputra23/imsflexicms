<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use App\Sections\Instagram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Menyusun ulang section beranda. Section beranda di luar daftar ini dihapus. */
class ImsHomeSeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $rep = fn ($k, $l, $fields) => ['key' => $k, 'label' => $l, 'type' => 'repeater', 'fields' => $fields];

        $new = [
            'hero_slider' => ['Hero Slider', [
                $rep('slides', 'Slide', [
                    $f('image', 'Foto slide', 'image'), $f('badge', 'Label kecil') + ['translatable' => true],
                    $f('tagline', 'Judul', 'textarea') + ['translatable' => true], $f('description', 'Deskripsi', 'textarea') + ['translatable' => true],
                    $f('button_text', 'Teks tombol') + ['translatable' => true], $f('button_url', 'URL tombol'),
                ]),
                $f('autoplay_seconds', 'Autoplay (detik, 0 = mati)', 'number'),
            ], ['slides' => [], 'autoplay_seconds' => 6]],
            'world_map' => ['Peta Dunia', [
                $rep('items', 'Negara tujuan', [
                    $f('flag', 'Bendera', 'image'),
                    $f('name', 'Nama negara') + ['translatable' => true],
                    $f('description', 'Isi (riwayat pesanan)', 'textarea') + ['translatable' => true],
                ]),
            ], self::worldMapDefaults()],
            'news_grid' => ['Berita Grid', [
                $f('placeholder', 'Teks kotak pencarian') + ['translatable' => true],
                $f('per_page', 'Jumlah berita per halaman (4-24)', 'number'),
            ], ['per_page' => 8]],
            'social_feed' => ['Feed Instagram', [
                $f('heading', 'Judul') + ['translatable' => true],
                $f('url', 'Link profil Instagram (mis. https://www.instagram.com/pt_inka/)', 'url'),
                $f('height', 'Tinggi kartu (px, kosong = 720)', 'number'),
            ], ['heading' => 'Ikuti Kami di Instagram', 'heading_en' => 'Follow Us on Instagram',
                'url' => 'https://www.instagram.com/pt_inka/', 'height' => 720]],
            'visitor_stats' => ['Statistik Pengunjung', [
                $rep('items', 'Angka', [$f('value', 'Angka'), $f('label', 'Keterangan')]),
            ], ['items' => [
                ['value' => '0', 'label' => 'Pengunjung Minggu Ini'], ['value' => '0', 'label' => 'Pengunjung Bulan Ini'],
                ['value' => '0', 'label' => 'Pengunjung Tahun Ini'], ['value' => '0', 'label' => 'Total Kunjungan'],
            ]]],
        ];

        DB::transaction(function () use ($new) {
            foreach ($new as $slug => [$name, $schema, $default]) {
                SectionType::updateOrCreate(['slug' => $slug], [
                    'name' => $name, 'description' => $name, 'category' => 'Company Profile',
                    'schema' => $schema, 'default_content' => $default, 'version' => 1, 'status' => 'active',
                ]);
            }

            // Feed Instagram kini hanya butuh link profil (diambil lewat embed resmi Instagram).
            // Section lama yang link-nya kosong/tidak valid diisi default; isian manual lama tidak dipakai lagi.
            $feeds = Page::where('is_homepage', true)->first()?->sections()
                ->whereHas('type', fn ($q) => $q->where('slug', 'social_feed'))->get() ?? collect();
            foreach ($feeds as $feed) {
                $c = $feed->content ?? [];
                if (! Instagram::username($c['url'] ?? null)) {
                    $feed->update(['content' => [
                        'heading' => $c['heading'] ?? 'Ikuti Kami di Instagram',
                        'heading_en' => $c['heading_en'] ?? 'Follow Us on Instagram',
                        'url' => 'https://www.instagram.com/pt_inka/',
                        'height' => 720,
                    ]]);
                }
            }

            // Peta dunia: isi daftar negara jika masih kosong; jika sudah ada, hanya bendera yang kosong
            // dilengkapi (cocokkan lewat nama negara). Teks yang sudah diubah admin tidak disentuh.
            $maps = Page::where('is_homepage', true)->first()?->sections()
                ->whereHas('type', fn ($q) => $q->where('slug', 'world_map'))->get() ?? collect();
            foreach ($maps as $map) {
                $c = $map->content ?? [];
                $defaults = self::worldMapDefaults()['items'];
                if (empty($c['items'])) {
                    $map->update(['content' => ['items' => $defaults]]);
                    continue;
                }
                $flags = collect($defaults)->pluck('flag', 'name');
                $c['items'] = array_map(function ($it) use ($flags) {
                    if (is_array($it) && blank($it['flag'] ?? null) && filled($flags[$it['name'] ?? ''] ?? null)) {
                        $it['flag'] = $flags[$it['name']];
                    }

                    return $it;
                }, $c['items']);
                $map->update(['content' => $c]);
            }

            // Buang jenis section lama dari dropdown. Yang masih dipakai halaman lain dipertahankan.
            $keep = ['product_showcase', ...array_keys($new)];
            $home = Page::where('is_homepage', true)->firstOrFail();
            // Beranda sudah pernah disusun: jangan timpa perubahan admin.
            $done = $home->sections()->whereHas('type', fn ($q) => $q->where('slug', 'news_grid'))->exists();

            // Ubah Hero Video (jika sudah terpasang) menjadi Hero Slider tanpa kehilangan isinya.
            $video = $home->sections()->whereHas('type', fn ($q) => $q->where('slug', 'hero_video'))->first();
            if ($video) {
                $video->update([
                    'section_type_id' => SectionType::where('slug', 'hero_slider')->value('id'),
                    'name' => 'Hero Slider',
                    'content' => ['slides' => [$this->slide($video->content ?? [])], 'autoplay_seconds' => 6],
                ]);
            }
            $old = $home->sections()->with('type')->get()->keyBy(fn ($s) => $s->type?->slug);
            $order = ['hero_slider', 'product_showcase', 'world_map', 'news_grid', 'social_feed', 'visitor_stats'];
            $types = SectionType::whereIn('slug', $order)->get()->keyBy('slug');

            if (! $done) {
                foreach ($old as $slug => $section) {
                    if (! in_array($slug, $order, true)) {
                        $section->delete();
                    }
                }
                $home->sections()->whereNotIn('section_type_id', $types->pluck('id'))->delete();

                foreach ($order as $i => $slug) {
                    if (isset($old[$slug])) {
                        $data = ['position' => $i + 1];
                        if ($slug === 'hero_slider') {
                            $prev = $old[$slug]->content['slides'] ?? [];
                            $data['content'] = ['slides' => array_map(fn ($x) => $x + $this->slide($x), $prev), 'autoplay_seconds' => 6];
                        }
                        $old[$slug]->update($data);
                        continue;
                    }
                    $content = $types[$slug]->default_content ?? [];
                    if ($slug === 'product_showcase') {
                        $content['items'] = array_map(fn ($t) => ['title' => $t, 'image' => null, 'url' => '#'],
                            ['Pertashop', 'Kereta Kedinasan', 'Track Motor Car']);
                    }
                    if ($slug === 'hero_slider') {
                        $content['slides'] = [$this->slide([])];
                    }
                    $home->sections()->create([
                        'section_type_id' => $types[$slug]->id, 'name' => $types[$slug]->name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => ['padding' => 'none'],
                    ]);
                }
            }

            SectionType::whereNotIn('slug', $keep)
                ->whereNotIn('id', PageSection::query()->select('section_type_id'))
                ->delete();
        });
    }

    /**
     * Isi awal peta dunia: negara tujuan ekspor seperti di website INKA.
     * Teks diringkas dengan kalimat sendiri. Admin cukup mengisi bendera, nama negara, dan isi.
     */
    public static function worldMapDefaults(): array
    {
        $c = fn (string $id, string $en, string $code, string $descId, string $descEn) => [
            'name' => $id, 'name_en' => $en, 'flag' => self::flag($code),
            'description' => $descId, 'description_en' => $descEn,
        ];

        return [
            'items' => [
                $c('Australia', 'Australia', 'au',
                    'Memesan 485 unit Freight Wagon Under Frame (Blizzard) dan 25 unit CQKY pada 2005-2006, serta 50 unit Platform Lokomotif yang masih berjalan sebagai proyek hingga kini.',
                    'Ordered 485 Blizzard freight wagon underframes and 25 CQKY units in 2005-2006, plus 50 locomotive platforms in a project that is still running.'),
                $c('Thailand', 'Thailand', 'th',
                    'Memesan 70 unit Ballast Hopper Wagon pada 1998, lalu menambah 20 unit lewat repeat order pada 2000.',
                    'Ordered 70 ballast hopper wagons in 1998, followed by a repeat order of 20 units in 2000.'),
                $c('Malaysia', 'Malaysia', 'my',
                    'Bekerja sama sejak 1991 dengan pesanan 150 unit Freight Wagon. Disusul 50 unit Bogie Reefer Flat dan 2 unit Power Generating Car (2002), 4 unit Air Buffet Class Car (2010), dan 12 unit Air Con Second Class Car (2012).',
                    'Partnership since 1991 with an order of 150 freight wagons, followed by 50 bogie reefer flats and 2 power generating cars (2002), 4 air buffet class cars (2010) and 12 air-con second class cars (2012).'),
                $c('Bangladesh', 'Bangladesh', 'bd',
                    'Memesan 50 unit Passenger Coach BG pada 2005. Repeat order 2016: 50 unit BG dan 100 unit MG. Pada 2017 kembali memesan 200 unit MG dan 50 unit BG.',
                    'Ordered 50 BG passenger coaches in 2005. Repeat order in 2016: 50 BG and 100 MG coaches. In 2017 it ordered another 200 MG and 50 BG coaches.'),
                $c('Filipina', 'Philippines', 'ph',
                    'Memesan 1 unit lokomotif pada 1996. Pesanan berlanjut hingga 2018: 2 trainset Diesel Multiple Unit, 3 unit lokomotif, 15 kereta penumpang PNR, dan 4 trainset Diesel Multiple Unit.',
                    'Ordered 1 locomotive in 1996. Orders continued through 2018: 2 diesel multiple unit trainsets, 3 locomotives, 15 PNR passenger cars and 4 more diesel multiple unit trainsets.'),
                $c('Singapura', 'Singapore', 'sg',
                    'Memesan 20 unit Well Wagon pada 2011-2012.',
                    'Ordered 20 well wagons in 2011-2012.'),
                $c('Selandia Baru', 'New Zealand', 'nz',
                    'Sejak 2021 memesan 131 unit Container Flat Wagon 50 feet dan 131 unit 60 feet. Proyek yang sedang berjalan mencakup 450 unit Container Flat Top Wagon.',
                    'Since 2021 it has ordered 131 50-foot and 131 60-foot container flat wagons. The ongoing project covers 450 container flat top wagons.'),
            ],
        ];
    }

    /**
     * Salin bendera bawaan (database/seeders/flags, lisensi MIT flag-icons) ke disk public
     * dan kembalikan path-nya. Gagal menulis tidak menggagalkan seeder: bendera dibiarkan kosong.
     */
    private static function flag(string $code): ?string
    {
        $src = database_path("seeders/flags/{$code}.svg");
        $path = "sections/flags/{$code}.svg";

        try {
            if (! is_file($src)) {
                return null;
            }
            $disk = Storage::disk('public');
            if (! $disk->exists($path)) {
                $disk->put($path, (string) file_get_contents($src));
            }

            return $path;
        } catch (\Throwable) {
            return null;
        }
    }

    /** Isi satu slide; nilai lama dipakai jika ada. */
    private function slide(array $old): array
    {
        return [
            'image' => $old['image'] ?? null,
            'badge' => $old['badge'] ?? 'PT INKA Multi Solusi',
            'tagline' => $old['heading'] ?? $old['tagline'] ?? 'Committed To Excellence',
            'description' => $old['description'] ?? 'To be a world class company of railways and urban transportation.',
            'button_text' => $old['button_text'] ?? 'Kontak Kami',
            'button_url' => $old['button_url'] ?? 'mailto:sekretariat@inkamultisolusi.co.id',
        ];
    }
}
