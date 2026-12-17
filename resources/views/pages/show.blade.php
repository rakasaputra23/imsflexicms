@extends('layouts.site')

@section('title', $page->seo_title ?: $page->title)

@section('meta')
    @if ($page->seo_description)
        <meta name="description" content="{{ $page->seo_description }}">
    @endif
    <link rel="canonical" href="{{ $page->seo_meta['canonical_url'] ?? $page->publicUrl() }}">
    <meta property="og:title" content="{{ $page->seo_title ?: $page->title }}">
    @if ($page->seo_description)
        <meta property="og:description" content="{{ $page->seo_description }}">
    @endif
    @if (! empty($page->seo_meta['og_image']))
        <meta property="og:image" content="{{ asset('storage/'.$page->seo_meta['og_image']) }}">
    @endif
    @if ($preview)
        <meta name="robots" content="noindex, nofollow">
    @endif
@endsection

@section('content')
    @php $previewStatus = $page->status; @endphp

    @if (trim($html) !== '')
        {!! $html !!}
    @else
        <div class="container" style="padding:40px 20px">
            <h1>{{ $page->title }}</h1>
            <p style="opacity:.6">Belum ada section yang ditampilkan pada halaman ini.</p>
        </div>
    @endif
@endsection
