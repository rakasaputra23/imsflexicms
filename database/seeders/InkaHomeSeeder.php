<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Menyusun ulang section beranda. Section beranda di luar daftar ini dihapus. */
class InkaHomeSeeder extends Seeder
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
            'world_map' => ['Peta Dunia', [$f('heading', 'Judul'), $f('image', 'Gambar peta', 'image')], []],
            'news_grid' => ['Berita Grid', [], []],
            'social_feed' => ['Feed Instagram', [
                $f('heading', 'Judul'), $f('username', 'Nama akun'), $f('name', 'Nama lengkap'),
                $f('followers', 'Jumlah pengikut'), $f('post_count', 'Jumlah kiriman'),
                $f('avatar', 'Foto profil', 'image'), $f('url', 'URL profil', 'url'),
                $rep('posts', 'Postingan', [$f('image', 'Foto', 'image'), $f('url', 'URL', 'url')]),
            ], ['heading' => 'Ikuti Kami di Instagram', 'username' => 'Instagram',
                'name' => 'PT INKA Multi Solusi', 'posts' => []]],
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
