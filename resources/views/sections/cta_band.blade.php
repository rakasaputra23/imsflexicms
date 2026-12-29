@php use App\Sections\Html; @endphp
<div class="container cb">
    <div>
        <h2>{{ Html::t($content, 'heading') }}</h2>
        <p>{{ Html::t($content, 'text') }}</p>
    </div>
    @if (! empty($content['button_url']))
        <a href="{{ Html::url($content['button_url']) }}">{{ Html::t($content, 'button_text') }}</a>
    @endif
</div>
