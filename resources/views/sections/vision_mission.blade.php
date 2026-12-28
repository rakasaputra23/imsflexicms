@php
    use App\Sections\Html;
    $intro = (string) Html::t($content, 'intro');
    $img = Html::media($content['image'] ?? null);
    $vision = (string) Html::t($content, 'vision');
    $missions = array_values(array_filter(
        (array) ($content['missions'] ?? []),
        fn ($m) => is_array($m) && filled($m['text'] ?? null),
    ));
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="cs-body">
        @if ($intro !== '')<p class="vm-intro">{{ $intro }}</p>@endif
        @if ($img)<img class="vm-img" src="{{ $img }}" alt="{{ Html::t($content, 'image_alt') }}">
        @else<div class="vm-img vm-empty" aria-hidden="true"></div>@endif

        @if ($vision !== '')
            <h2>{{ Html::t($content, 'vision_title') }}</h2>
            <p>{!! nl2br(e($vision)) !!}</p>
        @endif

        @if ($missions)
            <h2>{{ Html::t($content, 'mission_title') }}</h2>
            <ol class="vm-list">
                @foreach ($missions as $m)
                    <li>{{ Html::t($m, 'text') }}</li>
                @endforeach
            </ol>
        @endif
    </div>
</div>
