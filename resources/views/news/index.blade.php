@extends('layouts.site')

@section('title', __('site.news').' - '.config('app.name'))

@section('content')
    <div class="container page-body">
        <h1 class="col-title">{{ __('site.news') }}</h1>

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
