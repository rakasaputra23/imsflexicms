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
    <svg class="pb-wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60V28C240 2 520 0 760 14s460 30 680 12v34z" fill="#fff"/></svg>
</div>
