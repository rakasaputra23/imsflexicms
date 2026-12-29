@extends('layouts.site')

@section('title', \App\Sections\Html::t($item, 'title').' - '.config('app.name'))

@section('content')
    @php use App\Sections\Html; @endphp

    @include('sections.page_banner', ['content' => $banner])

    <article class="container kr-detail rich">
        @if ($img = Html::media($item['image'] ?? null))
            <img src="{{ $img }}" alt="{{ Html::t($item, 'title') }}">
        @endif

        {!! Html::clean((string) Html::t($item, 'body')) !!}

        @if (! empty($item['url']))
            <p>Kirimkan lamaran terbaik Anda melalui link berikut: <a href="{{ Html::url($item['url']) }}" target="_blank" rel="noopener">Pendaftaran</a></p>
        @endif

        <p><a href="{{ url('/karir') }}">&larr; Kembali ke Karir</a></p>
    </article>
@endsection
