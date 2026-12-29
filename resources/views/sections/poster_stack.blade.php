@php
    $images = array_values(array_filter((array) ($content['images'] ?? [])));
@endphp
<div class="container ps-stack">
    @forelse ($images as $i => $path)
        @if ($src = \App\Sections\Html::media($path))
            <a href="{{ $src }}" target="_blank" rel="noopener">
                <img src="{{ $src }}" alt="Informasi PKL dan Prakerin, halaman {{ $i + 1 }}" loading="{{ $i ? 'lazy' : 'eager' }}">
            </a>
        @endif
    @empty
        <p>Informasi belum tersedia.</p>
    @endforelse
</div>
