@php $img = \App\Sections\Html::media($content['image'] ?? null); @endphp
<div class="container wm">
    @if (! empty($content['heading']))<h2>{{ $content['heading'] }}</h2>@endif
    @if ($img)<img src="{{ $img }}" alt="Peta dunia" loading="lazy">@endif
</div>
