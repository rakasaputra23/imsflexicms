<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $q = is_string(request('q')) ? mb_substr(trim(request('q')), 0, 100) : '';

        $news = News::published()
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->whereLike('title', "%{$q}%")->orWhereLike('title_en', "%{$q}%")
            ))
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        return view('news.index', ['news' => $news, 'overlayHeader' => false, 'preview' => false]);
    }

    public function show(string $slug)
    {
        $item = News::published()->where('slug', $slug)->firstOrFail();

        return view('news.show', ['item' => $item, 'overlayHeader' => false, 'preview' => false]);
    }
}
