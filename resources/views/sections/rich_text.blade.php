@php
    use App\Sections\Html;
    $heading = (string) Html::t($content, 'heading');
    $center = ($content['align'] ?? '') === 'tengah';
@endphp
<div class="rt {{ $center ? 'is-center' : '' }}">
    @if ($heading !== '')<h2 class="mb-title">{{ $heading }}</h2>@endif
    <div class="rich">{!! Html::clean((string) Html::t($content, 'body')) !!}</div>
</div>
