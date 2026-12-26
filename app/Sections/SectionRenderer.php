<?php

namespace App\Sections;

use App\Models\Page;
use App\Models\PageSection;

class SectionRenderer
{
    public function __construct(private SectionRegistry $registry)
    {
    }

    /** Render semua section yang terlihat, berurutan sesuai posisi. */
    public function renderPage(Page $page): string
    {
        return $page->sections
            ->filter(fn (PageSection $s) => $s->is_visible && $s->type && $s->type->status === 'active')
            ->map(fn (PageSection $s) => $this->render($s))
            ->implode("\n");
    }

    public function render(PageSection $section): string
    {
        $type = $section->type;

        // Data lama tetap terbaca: nilai default type melengkapi key yang belum ada.
        $content = ($section->content ?? []) + ($type->default_content ?? []);
        $settings = $section->settings ?? [];

        $bg = $settings['background'] ?? null;
        $bg = is_string($bg) && preg_match('/^#[0-9a-fA-F]{3,8}$/', $bg) ? $bg : null;

        $alignment = $settings['alignment'] ?? ($content['alignment'] ?? 'left');
        $alignment = in_array($alignment, ['left', 'center', 'right'], true) ? $alignment : 'left';

        $padding = $settings['padding'] ?? 'medium';
        $padding = in_array($padding, ['none', 'small', 'medium', 'large'], true) ? $padding : 'medium';

        try {
            $inner = view($this->registry->viewFor($type->slug), [
                'content' => $content,
                'settings' => $settings,
                'type' => $type,
                'section' => $section,
            ])->render();
        } catch (\Throwable $e) {
            report($e); // satu section rusak tidak boleh merusak seluruh halaman
            return '';
        }

        return view('sections.wrapper', [
            'inner' => $inner,
            'section' => $section,
            'alignment' => $alignment,
            'padding' => $padding,
            // Section ini tampil selebar layar (tanpa container)
            'fullWidth' => in_array($type->slug, ['hero_slider', 'product_showcase', 'world_map', 'social_feed', 'page_banner'], true),
            'style' => $bg ? "background:{$bg};" : '',
        ])->render();
    }
}
