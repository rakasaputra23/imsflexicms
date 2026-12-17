<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page->seo_title ?: $page->title }}</title>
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
    <style>
        {!! $themeCss !!}
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--text);font-family:var(--body-font);line-height:1.6}
        h1,h2,h3{font-family:var(--heading-font);line-height:1.2;margin:0 0 .5em}
        img{max-width:100%;height:auto;border-radius:var(--radius)}
        a{color:var(--primary)}
        .bar{background:var(--accent);color:#1b2430;text-align:center;padding:8px;font-size:14px}
        .container{max-width:var(--container);margin:0 auto;padding:0 20px}
        .sec.pad-none{padding:0}.sec.pad-small{padding:calc(var(--spacing)*.5) 0}
        .sec.pad-medium{padding:var(--spacing) 0}.sec.pad-large{padding:calc(var(--spacing)*2) 0}
        .sec[data-section="hero"]{background:var(--primary);color:#fff}
        .sec[data-section="hero"] .lead{opacity:.9;font-size:1.15em}
        .hero-title{font-size:clamp(2rem,5vw,3.2rem)}
        .btn{display:inline-block;background:var(--accent);color:#1b2430;text-decoration:none;font-weight:600;padding:10px 20px;border-radius:var(--radius)}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-top:14px}
        .card{background:var(--surface);border-radius:var(--radius);padding:16px;text-align:left}
        .about{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;align-items:center;text-align:left}
        .rich{text-align:left}
    </style>
</head>
<body>
    @if ($preview)
        <div class="bar">Mode pratinjau — status halaman: <strong>{{ $page->status }}</strong></div>
    @endif

    @if (trim($html) !== '')
        {!! $html !!}
    @else
        <div class="container" style="padding:40px 20px">
            <h1>{{ $page->title }}</h1>
            <p style="opacity:.6">Belum ada section yang ditampilkan pada halaman ini.</p>
        </div>
    @endif
</body>
</html>
