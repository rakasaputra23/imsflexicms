@extends('layouts.site')

@section('title', $item->localized('title').' - '.config('app.name'))

@section('meta')
    @if ($item->localized('excerpt'))
        <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($item->localized('excerpt')), 160) }}">
    @endif
    <meta property="og:title" content="{{ $item->localized('title') }}">
    @if ($img = \App\Sections\Html::media($item->thumbnail))
        <meta property="og:image" content="{{ $img }}">
    @endif
@endsection

@section('content')
    @php
        $others = \App\Models\News::published()->whereKeyNot($item->getKey())->latest('published_at')->limit(4)->get();
    @endphp

    <header class="nd-hero" @if ($img = \App\Sections\Html::media($item->thumbnail)) style="background-image:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),url('{{ $img }}')" @endif>
        <div class="container">
            <time>{{ $item->published_at?->translatedFormat('j F Y') }}</time>
            <h1>{{ $item->localized('title') }}</h1>
        </div>
    </header>

    <article class="nd-body rich">
        {!! \App\Sections\Html::clean($item->localized('body') ?: $item->localized('excerpt')) !!}
        <p><a href="{{ route('news.index') }}">&larr; {{ __('site.back_to_news') }}</a></p>
    </article>

    @if ($others->isNotEmpty())
        <section class="nd-more">
            <div class="container">
                <h2>{{ app()->getLocale() === 'en' ? 'Explore more articles' : 'Jelajahi artikel menarik lainnya' }}</h2>
                <div class="ng-grid">
                    @foreach ($others as $n)
                        <a class="ng-card" href="{{ route('news.show', $n->slug) }}">
                            @if ($src = \App\Sections\Html::media($n->thumbnail))<img src="{{ $src }}" alt="" loading="lazy">@else<span class="ng-empty"></span>@endif
                            <div>
                                <h3>{{ $n->localized('title') }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($n->localized('excerpt'), 110) }}</p>
                                <small>{{ $n->published_at?->translatedFormat('j F Y') }}</small>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
