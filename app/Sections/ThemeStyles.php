<?php

namespace App\Sections;

use App\Models\Theme;

/** Menghasilkan CSS variable dari tema aktif (UI pengaturan tema dibuat di Phase 6). */
class ThemeStyles
{
    private const DEFAULTS = [
        'primary' => '#4f46e5', 'secondary' => '#0ea5e9', 'background' => '#ffffff',
        'surface' => '#f3f4f6', 'text' => '#1b2430', 'accent' => '#f59e0b',
        'heading_font' => 'Georgia, serif', 'body_font' => 'system-ui, sans-serif',
        'container_width' => '960', 'section_spacing' => '40', 'border_radius' => '10',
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
            .'--secondary:'.$color($v['secondary'], $D['secondary']).';'
            .'--bg:'.$color($v['background'], $D['background']).';'
            .'--surface:'.$color($v['surface'], $D['surface']).';'
            .'--text:'.$color($v['text'], $D['text']).';'
            .'--accent:'.$color($v['accent'], $D['accent']).';'
            .'--heading-font:'.$font($v['heading_font'], $D['heading_font']).';'
            .'--body-font:'.$font($v['body_font'], $D['body_font']).';'
            .'--container:'.$num($v['container_width'], $D['container_width']).'px;'
            .'--spacing:'.$num($v['section_spacing'], $D['section_spacing']).'px;'
            .'--radius:'.$num($v['border_radius'], $D['border_radius']).'px;'
            .'}';
    }
}
