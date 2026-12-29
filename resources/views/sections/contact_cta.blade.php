@php use App\Sections\Html; @endphp
<div class="container ct-cards">
    @foreach ((array) ($content['cards'] ?? []) as $c)
        <div class="ct-card">
            <div>
                <small>{{ Html::t($c, 'category') }}</small>
                <h3>{{ Html::t($c, 'title') }}</h3>
                @if (! empty($c['button_url']))<a href="{{ Html::url($c['button_url']) }}">{{ Html::t($c, 'button_text') }}</a>@endif
            </div>
            @if ($img = Html::media($c['image'] ?? null))<img src="{{ $img }}" alt="" loading="lazy">@endif
        </div>
    @endforeach
</div>
