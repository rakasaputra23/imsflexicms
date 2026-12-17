<?php

namespace App\Sections;

use Illuminate\Support\Facades\View;

/**
 * Registry renderer: setiap section type punya view `sections.{slug}`.
 * Section type kustom tanpa view khusus memakai `sections.generic`
 * yang dirender langsung dari schema. Tidak ada kode dari database yang dieksekusi.
 */
class SectionRegistry
{
    public function viewFor(string $slug): string
    {
        $slug = preg_replace('/[^a-z0-9_\-]/', '', strtolower($slug));

        return View::exists("sections.$slug") && $slug !== 'wrapper' && $slug !== 'generic'
            ? "sections.$slug"
            : 'sections.generic';
    }
}
