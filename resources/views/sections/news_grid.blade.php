@php
    $q = is_string(request('q')) ? trim(request('q')) : '';
    $news = \App\Models\News::published()
        ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->whereLike('title', "%{$q}%")->orWhereLike('title_en', "%{$q}%")))
        ->latest('published_at')->paginate(max(4, min(24, (int) ($content['per_page'] ?? 8))))->withQueryString()->fragment('berita');
@endphp
<div class="container ng" id="berita">
    <form class="ng-search" method="get" action="#berita">
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ \App\Sections\Html::t($content, 'placeholder') ?: 'Cari berdasarkan judul' }}" aria-label="Cari berita">
        <a href="{{ url()->current() }}#berita">Semua</a>
    </form>
    <div class="ng-grid">
        @forelse ($news as $n)
            <a class="ng-card" href="{{ route('news.show', $n->slug) }}">
                @if ($src = \App\Sections\Html::media($n->thumbnail))<img src="{{ $src }}" alt="" loading="lazy">@else<span class="ng-empty"></span>@endif
                <div>
                    <h3>{{ $n->localized('title') }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($n->localized('excerpt'), 110) }}</p>
                    <small>{{ $n->published_at?->translatedFormat('j F Y') }}</small>
                </div>
            </a>
        @empty
            <p>{{ __('site.no_news') }}</p>
        @endforelse
    </div>
    @if ($news->hasPages())
        <nav class="ng-pages">
            @if (! $news->onFirstPage())<a href="{{ $news->previousPageUrl() }}">&larr;</a>@endif
            @for ($p = max(1, $news->currentPage() - 2); $p <= min($news->lastPage(), $news->currentPage() + 2); $p++)
                <a href="{{ $news->url($p) }}" @class(['on' => $p === $news->currentPage()])>{{ $p }}</a>
            @endfor
            @if ($news->hasMorePages())<a href="{{ $news->nextPageUrl() }}">&rarr;</a>@endif
        </nav>
    @endif
</div>
