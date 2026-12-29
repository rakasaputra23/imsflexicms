@php
    use App\Sections\Html;
    $img = Html::media($content['image'] ?? null);
    $label = (string) Html::t($content, 'label');
    $title = (string) Html::t($content, 'title');
@endphp
<div class="pb {{ $img ? '' : 'is-empty' }}" @if ($img) style="background-image:url('{{ $img }}')" @endif>
    <div class="pb-in">
        @if ($label !== '')<span class="pb-label">{{ $label }}</span>@endif
        <h1>{{ $title }}</h1>
    </div>
    @include('partials.wave')
</div>
