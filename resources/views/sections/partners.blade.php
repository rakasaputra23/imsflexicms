<h2>{{ $content['heading'] ?? '' }}</h2>
@if (! empty($content['description']))
    <p>{!! nl2br(e($content['description'])) !!}</p>
@endif
<div class="grid">
    @foreach (($content['partners'] ?? []) as $p)
        <div class="card">
            @if ($logo = \App\Sections\Html::media($p['logo'] ?? null))
                <img src="{{ $logo }}" alt="{{ $p['name'] ?? '' }}" loading="lazy" style="max-height:60px">
            @endif
            @if (! empty($p['website_url']))
                <a href="{{ \App\Sections\Html::url($p['website_url']) }}" rel="noopener noreferrer" target="_blank">{{ $p['name'] ?? '' }}</a>
            @else
                <strong>{{ $p['name'] ?? '' }}</strong>
            @endif
        </div>
    @endforeach
</div>
