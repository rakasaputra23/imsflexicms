<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Sections\SectionRenderer;

class PageController extends Controller
{
    public function __construct(private SectionRenderer $renderer)
    {
    }

    public function home()
    {
        $page = Page::published()->where('is_homepage', true)->first();
        abort_unless($page, 404);

        return $this->render($page);
    }

    public function show(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        return $this->render($page);
    }

    /** Pratinjau draft: hanya untuk admin yang sudah login. */
    public function preview(Page $page)
    {
        abort_unless(auth()->check(), 403);

        return $this->render($page, preview: true);
    }

    private function render(Page $page, bool $preview = false)
    {
        $page->load('sections.type');

        // Header menumpuk di atas hero jika section pertama yang tampil adalah hero slider.
        $first = $page->sections->first(fn ($s) => $s->is_visible && $s->type && $s->type->status === 'active');

        return view('pages.show', [
            'page' => $page,
            'preview' => $preview,
            'html' => $this->renderer->renderPage($page),
            'overlayHeader' => $first?->type->slug === 'hero_slider',
        ]);
    }
}
