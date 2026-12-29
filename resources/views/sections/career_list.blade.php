@php
    use App\Sections\Html;
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;

    $items = collect((array) ($content['items'] ?? []))
        ->filter(fn ($i) => is_array($i) && filled($i['title'] ?? null))
        ->sortByDesc(fn ($i) => $i['start'] ?? '');
    $date = fn ($v) => empty($v) ? null : Carbon::parse($v)->translatedFormat('j F Y');
@endphp
<div class="container kr-list">
    @forelse ($items as $item)
        <a href="{{ route('career.show', Str::slug($item['title']) ?: '-') }}">
            <span>{{ Html::t($item, 'title') }}</span>
            <small>{{ implode(' - ', array_filter([$date($item['start'] ?? null), $date($item['end'] ?? null)])) }}</small>
            <i aria-hidden="true">&rarr;</i>
        </a>
    @empty
        <p>Belum ada pengumuman.</p>
    @endforelse
</div>
