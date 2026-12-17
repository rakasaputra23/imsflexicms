<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @yield('meta')
    <meta name="theme-color" content="#ff0800">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>{!! $themeCss !!}</style>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body id="top">
    @if ($preview ?? false)
        <div class="bar">Mode pratinjau — status halaman: <strong>{{ $previewStatus ?? '' }}</strong></div>
    @endif

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <a href="#top" class="to-top" aria-label="{{ __('site.back_to_top') }}"><span></span></a>

    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
