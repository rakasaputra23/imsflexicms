<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()->latest('published_at')->paginate(9);

        return view('news.index', ['news' => $news, 'overlayHeader' => false, 'preview' => false]);
    }

    public function show(string $slug)
    {
        $item = News::published()->where('slug', $slug)->firstOrFail();

        return view('news.show', ['item' => $item, 'overlayHeader' => false, 'preview' => false]);
    }
}
