@php
    use App\Sections\Html;
    use App\Sections\Instagram;

    $src = Instagram::embedUrl($content['url'] ?? null);
    $profile = Instagram::profileUrl($content['url'] ?? null);
    $username = Instagram::username($content['url'] ?? null);
    $heading = Html::t($content, 'heading');
    $height = (int) ($content['height'] ?? 0);
    $height = $height > 0 ? max(300, min(1400, $height)) : 720;
@endphp
<div class="sf">
    @if (filled($heading))<h2>{{ $heading }}</h2>@endif

    @if ($src)
        <div class="sf-embed" style="height:{{ $height }}px">
            <iframe src="{{ $src }}" title="Instagram {{ '@'.$username }}" loading="lazy" scrolling="no" allowtransparency="true"></iframe>
        </div>
        <p class="sf-link"><a href="{{ $profile }}" target="_blank" rel="noopener noreferrer">{{ app()->getLocale() === 'en' ? 'View on Instagram' : 'Lihat di Instagram' }}</a></p>
    @elseif (auth()->check())
        <p class="sf-hint">Isi "Link profil Instagram" pada section ini (mis. https://www.instagram.com/pt_inka/).</p>
    @endif
</div>
