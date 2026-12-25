@extends('layouts.site')

@section('title', __('site.news').' - '.config('app.name'))

@section('content')
    <div class="container page-body">
        <h1 class="col-title">{{ __('site.news') }}</h1>

        <form class="news-search" action="{{ route('news.index') }}" method="get" role="search">
            <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="{{ __('site.search_placeholder') }}" aria-label="{{ __('site.search_placeholder') }}">
            <button type="submit" class="btn-pill">{{ __('site.search') }}</button>
        </form>

        <div class="news-list">
            @forelse ($news as $n)
                @include('partials.news-card', ['n' => $n])
            @empty
                <p>{{ __('site.no_news') }}</p>
            @endforelse
        </div>

        <div class="pager">{{ $news->links() }}</div>
    </div>
@endsection
