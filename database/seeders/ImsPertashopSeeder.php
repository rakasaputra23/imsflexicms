<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Mitra Pertashop".
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsPertashopSeeder
 */
class ImsPertashopSeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        DB::transaction(function () use ($f, $tr) {
            $split = $this->type('info_split', 'Info + Gambar', [
                $f('badge', 'Label kecil') + $tr, $f('heading', 'Judul') + $tr, $f('body', 'Penjelasan', 'textarea') + $tr,
                ['key' => 'points', 'label' => 'Poin', 'type' => 'repeater', 'fields' => [$f('text', 'Isi poin', 'textarea') + $tr]],
                $f('image', 'Gambar', 'image'),
                $f('reverse', 'Gambar di kiri', 'boolean'), $f('tinted', 'Latar berwarna', 'boolean'),
            ]);
            $cta = $this->type('cta_band', 'Ajakan Daftar', [
                $f('heading', 'Judul') + $tr, $f('text', 'Penjelasan', 'textarea') + $tr,
                $f('button_text', 'Teks tombol') + $tr, $f('button_url', 'URL tombol (kosong = disembunyikan)'),
            ]);
            $hero = SectionType::where('slug', 'hero_slider')->firstOrFail();

            $page = Page::firstOrCreate(['slug' => 'mitra-pertashop'], [
                'title' => 'Mitra Pertashop', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Mitra Pertashop - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $points = fn (array $list) => array_map(fn ($t) => ['text' => $t], $list);
                $rows = [
                    [$hero, 'Hero', ['autoplay_seconds' => 0, 'slides' => [[
                        'image' => null, 'badge' => 'Mitra Pertashop',
                        'tagline' => 'Jadilah Lembaga Penyalur Pertamina dengan Modal Hanya Rp208 Jutaan',
                        'description' => '*Exclude PPN & biaya pengiriman',
                        'button_text' => 'Daftar Sekarang', 'button_url' => '/kontak',
                    ]]]],
                    [$split, 'Apa itu Pertashop', [
                        'badge' => 'Pertashop', 'heading' => 'Apa itu Pertashop?', 'image' => null,
                        'body' => 'Pertashop adalah lembaga penyalur Pertamina skala kecil yang disiapkan untuk melayani kebutuhan konsumen BBM non subsidi, LPG non subsidi, dan produk Pertamina Ritel lainnya yang tidak atau belum terlayani oleh lembaga penyalur Pertamina lain.',
                        'points' => [], 'reverse' => false, 'tinted' => false,
                    ]],
                    [$split, 'Keuntungan', [
                        'badge' => 'Keuntungan', 'heading' => 'Keuntungan Menjadi Mitra Pertashop', 'body' => '', 'image' => null,
                        'points' => $points([
                            'Penawaran kemitraan mudah, transparan & menguntungkan',
                            'Takaran & kualitas produk standar Pertamina',
                            'Harga jual sama dengan SPBU Pertamina',
                        ]), 'reverse' => true, 'tinted' => true,
                    ]],
                    [$split, 'Kriteria', [
                        'badge' => 'Kriteria', 'heading' => 'Kriteria Mitra Pertashop', 'body' => '', 'image' => null,
                        'points' => $points([
                            'Memiliki legalitas usaha berbentuk badan usaha dan/atau badan hukum (CV, koperasi, PT)',
                            'Memiliki kelengkapan dokumen legalitas berupa KTP, NPWP, Akta Perusahaan',
                            'Memiliki atau menguasai lahan untuk pengoperasian Pertashop',
                            'Mendapatkan rekomendasi dari kepala desa',
                        ]), 'reverse' => false, 'tinted' => false,
                    ]],
                    [$cta, 'Ajakan', [
                        'heading' => 'Bangun Impian Anda Bersama Kami',
                        'text' => 'Didukung oleh Workshop dengan fasilitas produksi yang lengkap serta personil yang berkompeten.',
                        'button_text' => 'Daftar Sekarang', 'button_url' => '/kontak',
                    ]],
                ];
                foreach ($rows as $i => [$type, $name, $content]) {
                    $page->sections()->create([
                        'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => ['padding' => 'none'],
                    ]);
                }
            }

            NavigationItem::where('label', 'Mitra Pertashop')->whereNull('page_id')
                ->where(fn ($q) => $q->whereNull('url')->orWhereIn('url', ['', '#']))->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }

    private function type(string $slug, string $name, array $schema): SectionType
    {
        return SectionType::updateOrCreate(['slug' => $slug], [
            'name' => $name, 'description' => $name, 'category' => 'Company Profile',
            'schema' => $schema, 'default_content' => [], 'version' => 1, 'status' => 'active',
        ]);
    }
}
