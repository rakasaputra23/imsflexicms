<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\SectionType;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun administrator awal. GANTI password setelah login pertama.
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@flexicms.test')],
            ['name' => 'Administrator', 'password' => Hash::make(env('ADMIN_PASSWORD', 'password'))]
        );

        // Tema default
        $theme = Theme::firstOrCreate(['name' => 'Default'], ['is_active' => true]);
        $defaults = [
            ['colors', 'primary', '#4f46e5'], ['colors', 'secondary', '#0ea5e9'],
            ['colors', 'background', '#ffffff'], ['colors', 'surface', '#f3f4f6'],
            ['colors', 'text', '#1b2430'], ['colors', 'accent', '#f59e0b'],
            ['typography', 'heading_font', 'Georgia, serif'],
            ['typography', 'body_font', 'system-ui, sans-serif'],
            ['layout', 'container_width', '960'], ['layout', 'section_spacing', '40'],
            ['layout', 'border_radius', '10'],
        ];
        foreach ($defaults as [$group, $key, $value]) {
            $theme->settings()->firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        }

        // Section type bawaan (contoh schema versi 1)
        $text = fn ($k, $l, $t = 'text', $req = false) => ['key' => $k, 'label' => $l, 'type' => $t, 'required' => $req];
        $types = [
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
        foreach ($types as [$name, $slug, $desc, $schema, $default]) {
            SectionType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $desc, 'category' => 'General',
                'schema' => $schema, 'default_content' => $default, 'version' => 1, 'status' => 'active',
            ]);
        }

        // Halaman beranda (draft) dan menu header
        $home = Page::firstOrCreate(['slug' => '/'], [
            'title' => 'Beranda', 'status' => Page::DRAFT, 'is_homepage' => true,
        ]);
        $menu = NavigationMenu::firstOrCreate(['slug' => 'main'], [
            'name' => 'Menu Utama', 'location' => 'header', 'is_active' => true,
        ]);
        NavigationItem::firstOrCreate(['navigation_menu_id' => $menu->id, 'label' => 'Beranda'], [
            'page_id' => $home->id, 'position' => 1,
        ]);
    }
}
