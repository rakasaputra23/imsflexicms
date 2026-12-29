<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Galeri" (pencarian + arsip tahun/bulan).
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsGallerySeeder
 */
class ImsGallerySeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        DB::transaction(function () use ($f, $tr) {
            $type = SectionType::updateOrCreate(['slug' => 'photo_archive'], [
                'name' => 'Galeri Arsip', 'description' => 'Foto dengan pencarian dan arsip tahun/bulan',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [
                    $f('heading', 'Judul') + $tr,
                    ['key' => 'items', 'label' => 'Foto', 'type' => 'repeater', 'fields' => [
                        $f('image', 'Foto', 'image'),
                        $f('title', 'Judul foto') + $tr,
                        $f('date', 'Tanggal', 'date'),
                    ]],
                ],
                'default_content' => ['heading' => 'Galeri', 'items' => []],
            ]);

            $page = Page::firstOrCreate(['slug' => 'galeri'], [
                'title' => 'Galeri', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Galeri - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $page->sections()->create([
                    'section_type_id' => $type->id, 'name' => 'Galeri', 'position' => 1,
                    'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'none'],
                    'content' => ['heading' => 'Galeri', 'heading_en' => 'Gallery', 'items' => []],
                ]);
            }

            // Banner sama seperti halaman lain; ditambahkan juga bila halaman sudah pernah dibuat.
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();
            if (! $page->sections()->where('section_type_id', $banner->id)->exists()) {
                $page->sections()->increment('position');
                $page->sections()->create([
                    'section_type_id' => $banner->id, 'name' => 'Banner', 'position' => 1,
                    'is_visible' => true, 'schema_version' => 1, 'settings' => ['padding' => 'none'],
                    'content' => ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Galeri', 'title_en' => 'Gallery'],
                ]);
            }

            NavigationItem::where('label', 'Galeri')->whereNull('page_id')->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }
}
