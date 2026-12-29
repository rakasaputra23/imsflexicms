<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Sections\Html;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    /** Detail satu pengumuman; datanya berasal dari section pada halaman "karir". */
    public function show(string $slug)
    {
        $page = Page::published()->where('slug', 'karir')->firstOrFail();
        $sections = $page->sections()->with('type')->where('is_visible', true)->get();

        $item = $sections->filter(fn ($s) => $s->type?->slug === 'career_list')
            ->flatMap(fn ($s) => (array) ($s->content['items'] ?? []))
            ->first(fn ($i) => Str::slug($i['title'] ?? '') === $slug);
        abort_unless($item, 404);

        $banner = $sections->first(fn ($s) => $s->type?->slug === 'page_banner')?->content ?? [];
        $banner['title'] = $banner['title_en'] = Html::t($item, 'title');

        return view('career.show', ['item' => $item, 'banner' => $banner, 'overlayHeader' => false, 'preview' => false]);
    }
}
