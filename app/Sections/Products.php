<?php

namespace App\Sections;

use App\Models\Page;
use Illuminate\Support\Str;

/** Daftar produk dari section "Katalog Produk" di semua halaman yang tayang, beserta alamat detailnya. */
class Products
{
    /** @return array<string, array{page: Page, section: int, index: int|string, item: array}> */
    public static function all(): array
    {
        $found = [];

        foreach (Page::published()->with('sections.type')->orderBy('id')->get() as $page) {
            foreach ($page->sections as $section) {
                if (! $section->is_visible || $section->type?->slug !== 'product_catalog' || $section->type->status !== 'active') {
                    continue;
                }

                foreach ((array) ($section->content['items'] ?? []) as $index => $item) {
                    if (! is_array($item) || blank($item['title'] ?? null)) {
                        continue;
                    }

                    $base = Str::slug(($item['slug'] ?? '') ?: $item['title']) ?: 'produk';

                    // Nama yang sama diberi akhiran -2, -3, dan seterusnya.
                    for ($slug = $base, $n = 2; isset($found[$slug]); $n++) {
                        $slug = "$base-$n";
                    }

                    $found[$slug] = ['page' => $page, 'section' => $section->id, 'index' => $index, 'item' => $item];
                }
            }
        }

        return $found;
    }
}
