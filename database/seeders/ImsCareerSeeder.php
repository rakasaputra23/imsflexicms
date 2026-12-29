<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Karir" (daftar pengumuman, detail di /karir/{judul}).
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsCareerSeeder
 */
class ImsCareerSeeder extends Seeder
{
    public function run(): void
    {
        $f = fn ($k, $l, $t = 'text') => ['key' => $k, 'label' => $l, 'type' => $t];
        $tr = ['translatable' => true];

        DB::transaction(function () use ($f, $tr) {
            $list = SectionType::updateOrCreate(['slug' => 'career_list'], [
                'name' => 'Daftar Karir', 'description' => 'Pengumuman rekrutmen dan halaman detailnya',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [
                    ['key' => 'items', 'label' => 'Pengumuman', 'type' => 'repeater', 'fields' => [
                        $f('title', 'Judul pengumuman') + $tr + ['required' => true],
                        $f('start', 'Tanggal mulai', 'date'), $f('end', 'Tanggal selesai', 'date'),
                        $f('image', 'Flyer / gambar', 'image'),
                        $f('body', 'Isi pengumuman', 'richtext') + $tr,
                        $f('url', 'Link pendaftaran', 'url'),
                    ]],
                ],
                'default_content' => ['items' => []],
            ]);
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

            $page = Page::firstOrCreate(['slug' => 'karir'], [
                'title' => 'Karir', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Karir - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $rows = [
                    [$banner, 'Banner', ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Karir IMS', 'title_en' => 'IMS Careers'], 'none'],
                    [$list, 'Pengumuman', ['items' => []], 'large'],
                ];
                foreach ($rows as $i => [$type, $name, $content, $padding]) {
                    $page->sections()->create([
                        'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content,
                        'settings' => ['padding' => $padding],
                    ]);
                }
            }

            NavigationItem::where('label', 'Karir')->whereNull('page_id')
                ->where(fn ($q) => $q->whereNull('url')->orWhereIn('url', ['', '#']))->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }
}
