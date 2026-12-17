<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\SectionType;
use Illuminate\Database\Seeder;

/** Isi contoh untuk homepage agar renderer bisa langsung dicoba. Aman dijalankan ulang. */
class SectionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $home = Page::where('is_homepage', true)->first();
        if (! $home || $home->sections()->exists()) {
            return;
        }

        $types = SectionType::pluck('id', 'slug');
        $rows = [
            ['hero', 'Hero utama', [
                'heading' => 'Building a Better Future',
                'description' => 'Solusi teknologi untuk bisnis Anda.',
                'button_text' => 'Hubungi Kami', 'button_url' => '#kontak', 'alignment' => 'center',
            ], ['alignment' => 'center', 'padding' => 'large']],
            ['about', 'Tentang', [
                'heading' => 'Tentang Kami',
                'description' => "Berdiri sejak 2012, kami melayani lebih dari 300 klien.\nTim kami berpengalaman di bidang teknologi.",
            ], ['padding' => 'medium']],
            ['services', 'Layanan', [
                'heading' => 'Layanan Kami', 'description' => '',
                'items' => [
                    ['title' => 'Web Development', 'description' => 'Website sesuai kebutuhan bisnis.'],
                    ['title' => 'Konsultasi IT', 'description' => 'Strategi dan arsitektur sistem.'],
                    ['title' => 'Dukungan 24/7', 'description' => 'Tim support siap membantu.'],
                ],
            ], ['padding' => 'medium', 'background' => '#f3f4f6']],
        ];

        foreach ($rows as $i => [$slug, $name, $content, $settings]) {
            if (! isset($types[$slug])) {
                continue;
            }
            $home->sections()->create([
                'section_type_id' => $types[$slug], 'name' => $name, 'position' => $i + 1,
                'is_visible' => true, 'schema_version' => 1, 'content' => $content, 'settings' => $settings,
            ]);
        }

        $home->update(['status' => Page::PUBLISHED]);
    }
}
