@php
    use App\Sections\Html;
    $img = Html::media($content['image'] ?? null);
    $points = array_values(array_filter((array) ($content['points'] ?? []), 'is_array'));
@endphp
<div @class(['is-band' => ! empty($content['tinted'])])>
    <div @class(['container is-split', 'is-reverse' => ! empty($content['reverse']), 'is-single' => ! $img])>
        <div>
            <span class="ct-badge">{{ Html::t($content, 'badge') }}</span>
            <h2>{{ Html::t($content, 'heading') }}</h2>
            @if (filled(Html::t($content, 'body')))<p>{!! nl2br(e(Html::t($content, 'body'))) !!}</p>@endif
            @if ($points)
                <ul>
                    @foreach ($points as $point)<li>{{ Html::t($point, 'text') }}</li>@endforeach
                </ul>
            @endif
        </div>
        @if ($img)<img src="{{ $img }}" alt="{{ Html::t($content, 'heading') }}" loading="lazy">@endif
    </div>
</div>
