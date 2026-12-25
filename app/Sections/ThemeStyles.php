<?php

namespace App\Sections;

use App\Models\Theme;

/** Menghasilkan CSS variable dari tema aktif (UI pengaturan tema dibuat di Phase 6). */
class ThemeStyles
{
    public const DEFAULTS = [
        'primary' => '#ff0800', 'primary_dark' => '#a80010', 'secondary' => '#0ea5e9',
        'background' => '#ffffff', 'surface' => '#f5f5f5', 'text' => '#222222',
        'accent' => '#ffd400', 'dark' => '#1c1c1c',
        'heading_font' => 'Figtree, Arial, sans-serif', 'body_font' => 'Figtree, Arial, sans-serif',
        'container_width' => '1140', 'section_spacing' => '40', 'border_radius' => '6',
    ];

    public static function css(): string
    {
        $v = self::DEFAULTS;

        $theme = Theme::query()->where('is_active', true)->first();
        if ($theme) {
            foreach ($theme->settings as $s) {
                if (array_key_exists($s->key, $v) && filled($s->value)) {
                    $v[$s->key] = $s->value;
                }
            }
        }

        $color = fn ($x, $d) => preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $x) ? $x : $d;
        $font = fn ($x, $d) => preg_match('/^[A-Za-z0-9 ,\'"-]{1,80}$/', (string) $x) ? $x : $d;
        $num = fn ($x, $d) => is_numeric($x) ? (int) $x : (int) $d;
        $D = self::DEFAULTS;

        return ':root{'
            .'--primary:'.$color($v['primary'], $D['primary']).';'
            .'--primary-dark:'.$color($v['primary_dark'], $D['primary_dark']).';'
            .'--secondary:'.$color($v['secondary'], $D['secondary']).';'
            .'--bg:'.$color($v['background'], $D['background']).';'
            .'--surface:'.$color($v['surface'], $D['surface']).';'
            .'--text:'.$color($v['text'], $D['text']).';'
            .'--accent:'.$color($v['accent'], $D['accent']).';'
            .'--dark:'.$color($v['dark'], $D['dark']).';'
            .'--heading-font:'.$font($v['heading_font'], $D['heading_font']).';'
            .'--body-font:'.$font($v['body_font'], $D['body_font']).';'
            .'--container:'.$num($v['container_width'], $D['container_width']).'px;'
            .'--spacing:'.$num($v['section_spacing'], $D['section_spacing']).'px;'
            .'--radius:'.$num($v['border_radius'], $D['border_radius']).'px;'
            .'}';
    }
}
