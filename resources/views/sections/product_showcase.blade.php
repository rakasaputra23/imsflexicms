@php
    use App\Sections\Html;
    $items = array_values(array_filter((array) ($content['items'] ?? []), 'is_array'));
    $map = ['kiri' => 'left', 'kanan' => 'right', 'tengah' => 'center'];
@endphp
@if (filled(Html::t($content, 'heading')))
    <div class="ps-head"><span class="tag-arrow">{{ Html::t($content, 'heading') }}</span></div>
@endif
<div class="ps">
    @foreach ($items as $i => $it)
        @php
            // Posisi gambar: sesuai pilihan admin, atau selang-seling otomatis jika kosong.
            $layout = $map[$it['layout'] ?? ''] ?? ($i % 2 === 0 ? 'right' : 'left');
            $img = Html::media($it['image'] ?? null);
            $href = Html::url($it['url'] ?? '#');
            $title = (string) Html::t($it, 'title');
        @endphp
        <article class="ps-item ps-{{ $layout }}">
            <div class="ps-text">
                <h3>{{ $title }}</h3>
                <a class="more" href="{{ $href }}">{{ __('site.more') }}</a>
            </div>
            <div class="ps-img {{ $img ? '' : 'is-empty' }}">
                @if ($img)<img src="{{ $img }}" alt="{{ $title }}" loading="lazy">@endif
            </div>
        </article>
    @endforeach
</div>
