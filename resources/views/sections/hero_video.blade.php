@php
    use App\Sections\Html;
    $img = Html::media($content['image'] ?? null);
    $video = Html::url($content['video_url'] ?? '');
@endphp
<div class="hv" @if ($img) style="background-image:url('{{ $img }}')" @endif>
    @if ($video !== '#')<video src="{{ $video }}" autoplay muted loop playsinline></video>@endif
    <div class="container hv-text">
        <span class="hv-badge">{{ $content['badge'] ?? '' }}</span>
        <h1>{{ $content['heading'] ?? '' }}</h1>
        <p>{{ $content['description'] ?? '' }}</p>
        @if (! empty($content['button_text']))
            <a class="hv-btn" href="{{ Html::url($content['button_url'] ?? '#') }}">{{ $content['button_text'] }} &#9993;</a>
        @endif
    </div>
</div>
