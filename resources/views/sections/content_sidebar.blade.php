@php
    use App\Sections\Html;
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="cs-body rich">{!! Html::clean((string) Html::t($content, 'body')) !!}</div>
</div>
