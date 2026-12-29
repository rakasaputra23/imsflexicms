@extends('layouts.site')

@section('title', \App\Sections\Html::t($item, 'title').' - '.config('app.name'))

@section('content')
    @php
        use App\Sections\Html;
        $en = app()->getLocale() === 'en';
        $title = Html::t($item, 'title');
    @endphp

    <article class="container pd">
        <div class="pd-top">
            <div class="pd-media">
                @if ($images)
                    <div class="pd-thumbs">
                        @foreach ($images as $src)
                            <button type="button" @class(['on' => $loop->first]) data-src="{{ $src }}" aria-label="{{ $en ? 'Photo' : 'Foto' }} {{ $loop->iteration }}"><img src="{{ $src }}" alt=""></button>
                        @endforeach
                    </div>
                    <div class="pd-main"><img src="{{ $images[0] }}" alt="{{ $title }}"></div>
                @else
                    <div class="pd-main pd-empty">{{ $en ? 'No photo yet' : 'Belum ada foto' }}</div>
                @endif
            </div>
            <div class="pd-info">
                <a href="{{ $category->publicUrl() }}">{{ $categoryName }}</a>
                <h1>{{ $title }}</h1>
                <p>{{ Html::t($item, 'description') }}</p>
            </div>
        </div>

        @if ($body !== '' || $specs)
            @php $first = $body !== '' ? 'desc' : 'spec'; @endphp
            <div class="pd-tabs" role="tablist">
                @if ($body !== '')
                    <button type="button" role="tab" data-tab="desc" @class(['on' => $first === 'desc'])>{{ $en ? 'Description' : 'Deskripsi' }}</button>
                @endif
                @if ($specs)
                    <button type="button" role="tab" data-tab="spec" @class(['on' => $first === 'spec'])>{{ $en ? 'Additional Information' : 'Informasi Tambahan' }}</button>
                @endif
            </div>
            @if ($body !== '')
                <div class="pd-panel rich" data-panel="desc">{!! $body !!}</div>
            @endif
            @if ($specs)
                <div class="pd-panel" data-panel="spec" @if ($first !== 'spec') hidden @endif>
                    <h2>{{ $en ? 'Technical Data' : 'Data Teknis' }}</h2>
                    <table class="pd-specs">
                        @foreach ($specs as $spec)
                            <tr><th scope="row">{{ Html::t($spec, 'label') }}</th><td>: {{ Html::t($spec, 'value') }}</td></tr>
                        @endforeach
                    </table>
                </div>
            @endif
        @endif
    </article>

    <script>
    (function (root) {
        var main = root.querySelector('.pd-main img');
        root.querySelectorAll('.pd-thumbs button').forEach(function (b) {
            b.onclick = function () {
                main.src = b.dataset.src;
                root.querySelectorAll('.pd-thumbs button').forEach(function (x) { x.classList.toggle('on', x === b); });
            };
        });
        root.querySelectorAll('.pd-tabs button').forEach(function (tab) {
            tab.onclick = function () {
                root.querySelectorAll('.pd-tabs button').forEach(function (t) { t.classList.toggle('on', t === tab); });
                root.querySelectorAll('.pd-panel').forEach(function (p) { p.hidden = p.dataset.panel !== tab.dataset.tab; });
            };
        });
    })(document.currentScript.previousElementSibling);
    </script>
@endsection
