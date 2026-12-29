@php
    use App\Sections\Html;
    use Illuminate\Support\Carbon;

    $all = collect((array) ($content['items'] ?? []))->filter(fn ($i) => is_array($i) && ! empty($i['image']));
    $q = is_string(request('q')) ? trim(request('q')) : '';
    $year = (int) request('tahun');
    $month = (int) request('bulan');
    $date = fn ($i) => empty($i['date']) ? null : Carbon::parse($i['date']);
    $years = $all->map(fn ($i) => $date($i)?->year)->filter()->unique()->sortDesc();

    $found = $all
        ->filter(fn ($i) => $q === '' || mb_stripos((string) Html::t($i, 'title'), $q) !== false)
        ->filter(fn ($i) => ! $year || $date($i)?->year === $year)
        ->filter(fn ($i) => ! $month || $date($i)?->month === $month)
        ->sortByDesc(fn ($i) => $i['date'] ?? '')
        ->values();

    $last = max(1, (int) ceil($found->count() / 8));
    $current = min($last, max(1, (int) request('hal', 1)));
    $link = fn ($n) => request()->fullUrlWithQuery(['hal' => $n]);
@endphp
<div class="container ga">
    <form class="ga-bar" method="get">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari berdasarkan judul" aria-label="Pencarian">
        <select name="tahun" aria-label="Tahun">
            <option value="">Semua tahun</option>
            @foreach ($years as $y)<option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>@endforeach
        </select>
        <select name="bulan" aria-label="Bulan">
            <option value="">Semua bulan</option>
            @foreach (range(1, 12) as $m)<option value="{{ $m }}" @selected($m === $month)>{{ Carbon::create(2000, $m, 1)->translatedFormat('F') }}</option>@endforeach
        </select>
        <button>Cari</button>
        <a href="{{ url()->current() }}">Semua</a>
    </form>
    <div class="ga-grid">
        @forelse ($found->forPage($current, 8) as $item)
            <a class="ga-card" href="{{ Html::media($item['image']) }}" target="_blank" rel="noopener">
                <img src="{{ Html::media($item['image']) }}" alt="" loading="lazy">
                <div><h3>{{ Html::t($item, 'title') }}</h3><small>{{ $date($item)?->translatedFormat('j F Y') }}</small></div>
            </a>
        @empty
            <p>Belum ada foto.</p>
        @endforelse
    </div>
    @if ($last > 1)
        <nav class="ga-pages" aria-label="Halaman galeri">
            @if ($current > 1)<a href="{{ $link($current - 1) }}" aria-label="Sebelumnya">&larr;</a>@endif
            @for ($p = max(1, $current - 2); $p <= min($last, $current + 2); $p++)
                <a href="{{ $link($p) }}" @class(['on' => $p === $current])>{{ $p }}</a>
            @endfor
            @if ($current < $last)<a href="{{ $link($current + 1) }}" aria-label="Berikutnya">&rarr;</a>@endif
        </nav>
    @endif
</div>
