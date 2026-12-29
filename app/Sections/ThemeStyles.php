<?php

namespace App\Sections;

use App\Models\Theme;

/** Menghasilkan CSS variable dari tema aktif; diatur lewat halaman "Tema" di admin. */
class ThemeStyles
{
    public const DEFAULTS = [
        'primary' => '#ff0800', 'primary_dark' => '#a80010', 'heading' => '#1f2a44',
        'panel' => '#17234a', 'footer' => '#222633', 'background' => '#ffffff',
        'surface' => '#f5f5f5', 'text' => '#222222', 'accent' => '#ffd400',
        'heading_font' => 'Figtree, Arial, sans-serif', 'body_font' => 'Figtree, Arial, sans-serif',
        'page_width' => '1920', 'section_spacing' => '40', 'corner_radius' => '8',
    ];

    /** Pilihan font: nilai CSS => nama yang tampil di admin. */
    public const FONTS = [
        'Figtree, Arial, sans-serif' => 'Figtree',
        'Inter, Arial, sans-serif' => 'Inter',
        'Roboto, Arial, sans-serif' => 'Roboto',
        'Poppins, Arial, sans-serif' => 'Poppins',
        'Montserrat, Arial, sans-serif' => 'Montserrat',
        "'Open Sans', Arial, sans-serif" => 'Open Sans',
        'Nunito, Arial, sans-serif' => 'Nunito',
        'Arial, Helvetica, sans-serif' => 'Arial (tanpa unduhan)',
    ];

    /** Nilai tema aktif yang sudah divalidasi; yang kosong atau tidak valid memakai bawaan. */
    public static function values(): array
    {
        $v = self::DEFAULTS;
        $stored = Theme::query()->where('is_active', true)->first()?->settings->pluck('value', 'key') ?? collect();

        foreach (self::DEFAULTS as $key => $default) {
            $value = (string) ($stored[$key] ?? '');
            $valid = match (true) {
                str_ends_with($key, '_font') => array_key_exists($value, self::FONTS),
                in_array($key, ['page_width', 'section_spacing', 'corner_radius'], true) => ctype_digit($value),
                default => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value),
            };
            $v[$key] = $valid ? $value : $default;
        }

        return $v;
    }

    /** Alamat Google Fonts untuk font yang dipilih (null jika tidak perlu diunduh). */
    public static function fontUrl(): ?string
    {
        $v = self::values();
        $names = array_unique(array_filter(
            array_map(fn ($f) => trim(strtok($f, ','), "' "), [$v['heading_font'], $v['body_font']]),
            fn ($n) => $n !== 'Arial',
        ));

        if (! $names) {
            return null;
        }

        return 'https://fonts.googleapis.com/css2?'.implode('&', array_map(
            fn ($n) => 'family='.str_replace(' ', '+', $n).':wght@400;500;600;700;800', $names,
        )).'&display=swap';
    }

    public static function css(): string
    {
        $v = self::values();

        return ':root{'
            .'--primary:'.$v['primary'].';--primary-dark:'.$v['primary_dark'].';'
            .'--heading:'.$v['heading'].';--panel:'.$v['panel'].';--footer:'.$v['footer'].';'
            .'--bg:'.$v['background'].';--surface:'.$v['surface'].';--text:'.$v['text'].';--accent:'.$v['accent'].';'
            .'--heading-font:'.$v['heading_font'].';--body-font:'.$v['body_font'].';'
            .'--page-width:'.(int) $v['page_width'].'px;--container:1140px;'
            .'--spacing:'.(int) $v['section_spacing'].'px;--radius:'.(int) $v['corner_radius'].'px;'
            .'}';
    }
}
