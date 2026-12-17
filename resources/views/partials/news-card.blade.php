@php $thumb = \App\Sections\Html::media($n->thumbnail); @endphp
<article class="news-card">
    <a class="news-thumb {{ $thumb ? '' : 'is-empty' }}" href="{{ route('news.show', $n->slug) }}" tabindex="-1" aria-hidden="true">
        @if ($thumb)<img src="{{ $thumb }}" alt="" loading="lazy">@endif
    </a>
    <div class="news-body">
        <time class="news-date">{{ $n->published_at?->translatedFormat('d M Y') }}</time>
        <h3><a href="{{ route('news.show', $n->slug) }}">{{ $n->localized('title') }}</a></h3>
        @if ($n->localized('excerpt'))
            <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $n->localized('excerpt')), 150) }}</p>
        @endif
        <a class="more" href="{{ route('news.show', $n->slug) }}">{{ __('site.more') }}</a>
    </div>
</article>
