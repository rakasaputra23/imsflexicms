<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Halaman "Prakerin": banner dan gambar informasi berurutan.
 * Aman dijalankan ulang: halaman yang sudah berisi section tidak ditimpa.
 *
 *   php artisan db:seed --class=ImsPrakerinSeeder
 */
class ImsPrakerinSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $posters = SectionType::updateOrCreate(['slug' => 'poster_stack'], [
                'name' => 'Gambar Berurutan', 'description' => 'Beberapa gambar/poster disusun dari atas ke bawah',
                'category' => 'Company Profile', 'version' => 1, 'status' => 'active',
                'schema' => [['key' => 'images', 'label' => 'Gambar (seret untuk mengatur urutan)', 'type' => 'gallery']],
                'default_content' => ['images' => []],
            ]);
            $banner = SectionType::where('slug', 'page_banner')->firstOrFail();

            $page = Page::firstOrCreate(['slug' => 'prakerin'], [
                'title' => 'Prakerin', 'status' => Page::PUBLISHED, 'is_homepage' => false,
                'seo_title' => 'Informasi PKL dan Prakerin - PT INKA Multi Solusi',
            ]);

            if (! $page->sections()->exists()) {
                $rows = [
                    [$banner, 'Banner', ['image' => null, 'label' => 'PT INKA MULTI SOLUSI', 'label_en' => 'PT INKA MULTI SOLUSI',
                        'title' => 'Informasi Pendaftaran PKL dan Prakerin', 'title_en' => 'Internship Registration Information'], 'none'],
                    [$posters, 'Gambar Informasi', ['images' => []], 'large'],
                ];
                foreach ($rows as $i => [$type, $name, $content, $padding]) {
                    $page->sections()->create([
                        'section_type_id' => $type->id, 'name' => $name, 'position' => $i + 1,
                        'is_visible' => true, 'schema_version' => 1, 'content' => $content,
                        'settings' => ['padding' => $padding],
                    ]);
                }
            }

            NavigationItem::where('label', 'Prakerin')->whereNull('page_id')
                ->where(fn ($q) => $q->whereNull('url')->orWhereIn('url', ['', '#']))->get()
                ->each(fn (NavigationItem $item) => $item->update(['page_id' => $page->id, 'url' => null]));
        });
    }
}
