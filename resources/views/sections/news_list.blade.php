@php
    use App\Sections\Html;
    use App\Models\News;
    $limit = max(1, min(12, (int) ($content['limit'] ?? 4)));
    $news = News::published()->latest('published_at')->limit($limit)->get();
    $showGallery = (bool) ($content['show_gallery'] ?? true);
    $photos = array_values(array_filter((array) ($content['gallery'] ?? []), 'is_string'));
@endphp
<div class="nw-grid {{ $showGallery ? 'has-gallery' : '' }}">
    <div class="nw-col">
        <h2 class="col-title">{{ Html::t($content, 'heading') ?: __('site.news') }}</h2>
        <div class="news-list">
            @forelse ($news as $n)
                @include('partials.news-card', ['n' => $n])
            @empty
                <p>{{ __('site.no_news') }}</p>
            @endforelse
        </div>
        <div class="nw-more">
            <a class="btn-red" href="{{ route('news.index') }}">{{ __('site.see_more') }}</a>
        </div>
    </div>

    @if ($showGallery)
        <aside class="nw-col">
            <h2 class="col-title">{{ Html::t($content, 'gallery_heading') ?: __('site.gallery') }}</h2>
            <div class="gallery-grid">
                @foreach ($photos as $p)
                    @if ($src = Html::media($p))
                        <a href="{{ $src }}" target="_blank" rel="noopener noreferrer"><img src="{{ $src }}" alt="" loading="lazy"></a>
                    @endif
                @endforeach
            </div>
        </aside>
    @endif
</div>
