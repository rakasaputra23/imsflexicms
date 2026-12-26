@php
    use App\Sections\Html;
    $img = Html::media($content['image'] ?? null);
    $heading = (string) Html::t($content, 'heading');
    $caption = (string) Html::t($content, 'caption');
    $body = (string) Html::t($content, 'body');
    $width = in_array($content['image_width'] ?? '', ['sedang', 'penuh'], true) ? $content['image_width'] : 'penuh';
@endphp
<div class="mb">
    @if ($heading !== '')<h2 class="mb-title">{{ $heading }}</h2>@endif
    @if ($img || auth()->check())
        <figure class="mb-fig mb-{{ $width }} {{ $img ? '' : 'is-empty' }}">
            @if ($img)<img src="{{ $img }}" alt="{{ $heading }}" loading="lazy">@else<span>Gambar belum diunggah</span>@endif
            @if ($caption !== '')<figcaption>{{ $caption }}</figcaption>@endif
        </figure>
    @endif
    @if (trim($body) !== '')<div class="mb-body rich">{!! Html::clean($body) !!}</div>@endif
</div>
