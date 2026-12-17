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
    <article class="container page-body news-detail">
        <p class="news-date">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
        <h1>{{ $item->localized('title') }}</h1>

        @if ($img = \App\Sections\Html::media($item->thumbnail))
            <img src="{{ $img }}" alt="{{ $item->localized('title') }}" class="news-hero">
        @endif

        <div class="rich">{!! \App\Sections\Html::clean($item->localized('body') ?: $item->localized('excerpt')) !!}</div>

        <p><a href="{{ route('news.index') }}">&larr; {{ __('site.back_to_news') }}</a></p>
    </article>
@endsection
