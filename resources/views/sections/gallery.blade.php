@php
    use App\Sections\Html;
    $photos = array_values(array_filter((array) ($content['images'] ?? []), 'is_string'));
@endphp
@if (filled(Html::t($content, 'heading')))
    <h2 class="col-title">{{ Html::t($content, 'heading') }}</h2>
@endif
<div class="gallery-grid gallery-wide">
    @foreach ($photos as $p)
        @if ($src = Html::media($p))
            <a href="{{ $src }}" target="_blank" rel="noopener noreferrer"><img src="{{ $src }}" alt="" loading="lazy"></a>
        @endif
    @endforeach
</div>
