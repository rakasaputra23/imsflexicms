<?php

namespace App\Http\Controllers;

use App\Sections\Html;
use App\Sections\Products;

class ProductController extends Controller
{
    /** Detail satu produk; datanya berasal dari section "Katalog Produk". */
    public function show(string $slug)
    {
        $product = Products::all()[$slug] ?? null;
        abort_unless($product, 404);

        $item = $product['item'];
        $images = array_values(array_filter(array_map(
            fn ($path) => Html::media($path),
            [$item['image'] ?? null, ...array_values((array) ($item['gallery'] ?? []))],
        )));

        return view('product.show', [
            'item' => $item,
            'images' => $images,
            'category' => $product['page'],
            // Nama Inggris kategori diambil dari banner halamannya.
            'categoryName' => Html::t($product['page']->sections->first(fn ($s) => $s->type?->slug === 'page_banner')?->content ?? [], 'title') ?: $product['page']->title,
            'specs' => array_values(array_filter((array) ($item['specs'] ?? []), fn ($s) => is_array($s) && filled($s['label'] ?? null))),
            'body' => trim(Html::clean((string) Html::t($item, 'body'))),
            'overlayHeader' => false,
            'preview' => false,
        ]);
    }
}
