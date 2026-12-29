@php
    use App\Sections\Html;
    $docs = array_values(array_filter((array) ($content['documents'] ?? []), 'is_array'));
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="dl">
        <h2>{{ Html::t($content, 'heading') }}</h2>
        <ul>
            @forelse ($docs as $doc)
                @php $href = Html::media($doc['file'] ?? null) ?: (filled($doc['url'] ?? null) ? Html::url($doc['url']) : null); @endphp
                <li>
                    <span>{{ Html::t($doc, 'title') }}</span>
                    @if ($href)
                        <a href="{{ $href }}" target="_blank" rel="noopener">Lihat</a>
                    @else
                        <em>Belum tersedia</em>
                    @endif
                </li>
            @empty
                <li><em>Belum ada dokumen.</em></li>
            @endforelse
        </ul>
    </div>
</div>
