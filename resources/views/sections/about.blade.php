<div class="about">
    <div>
        <h2>{{ $content['heading'] ?? '' }}</h2>
        @if (! empty($content['description']))
            <p>{!! nl2br(e($content['description'])) !!}</p>
        @endif
    </div>
    @if ($img = \App\Sections\Html::media($content['image'] ?? null))
        <img src="{{ $img }}" alt="{{ $content['heading'] ?? '' }}" loading="lazy">
    @endif
</div>
