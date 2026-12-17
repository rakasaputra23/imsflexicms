<h1 class="hero-title">{{ $content['heading'] ?? '' }}</h1>
@if (! empty($content['description']))
    <p class="lead">{!! nl2br(e($content['description'])) !!}</p>
@endif
@if (! empty($content['button_text']))
    <a class="btn" href="{{ \App\Sections\Html::url($content['button_url'] ?? '#') }}">{{ $content['button_text'] }}</a>
@endif
