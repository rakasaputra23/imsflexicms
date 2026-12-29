@php
    use App\Sections\Html;
    $items = array_values(array_filter((array) ($content['items'] ?? []), 'is_array'));
    // Daftar kategori dari admin, ditambah kategori yang hanya tertulis di produk.
    $cats = array_values(array_unique(array_filter(array_merge(
        array_column((array) ($content['categories'] ?? []), 'name'),
        array_column($items, 'category')
    ))));
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="pc">
        @if ($cats)
            <div class="pc-tabs">
                @foreach (['', ...$cats] as $cat)
                    <button type="button" data-cat="{{ $cat }}" @class(['on' => $cat === ''])>{{ $cat ?: 'Semua' }}</button>
                @endforeach
            </div>
        @endif
        @if ($items)
            <div class="pc-stage">
                @foreach ($items as $item)
                    <figure class="pc-item" data-cat="{{ $item['category'] ?? '' }}" data-desc="{{ Html::t($item, 'description') }}">
                        @if ($src = Html::media($item['image'] ?? null))<img src="{{ $src }}" alt="">@endif
                        @if (! empty($item['category']))<span>{{ $item['category'] }}</span>@endif
                        <figcaption>{{ Html::t($item, 'title') }}</figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="pc-nav">
                <button type="button" class="pc-prev" aria-label="Sebelumnya">&larr;</button>
                <div class="pc-dots"></div>
                <button type="button" class="pc-next" aria-label="Berikutnya">&rarr;</button>
            </div>
            <p class="pc-desc"></p>
        @else
        @endif
        <p class="pc-none" @if ($items) hidden @endif>Belum ada produk.</p>
    </div>
</div>
@if ($items || $cats)
<script>
(function (root) {
    var all = [].slice.call(root.querySelectorAll('.pc-item')), list = all, cur = 0;
    var dots = root.querySelector('.pc-dots');
    var empty = root.querySelector('.pc-none');
    function show(n) {
        if (empty) empty.hidden = list.length > 0;
        root.querySelectorAll('.pc-stage, .pc-nav, .pc-desc').forEach(function (el) { el.hidden = !list.length; });
        all.forEach(function (el) { el.className = 'pc-item'; });
        if (!list.length) return;
        cur = (n + list.length) % list.length;
        list.forEach(function (el, i) {
            // Jarak melingkar dari kartu tengah: -2..2 terlihat, sisanya tersembunyi.
            var d = (i - cur + list.length) % list.length;
            if (d > list.length / 2) d -= list.length;
            if (Math.abs(d) <= 2) el.classList.add('p' + (d + 2));
        });
        root.querySelector('.pc-desc').textContent = list[cur].dataset.desc;
        dots.innerHTML = '';
        list.forEach(function (_, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Produk ' + (i + 1));
            if (i === cur) b.className = 'on';
            b.onclick = function () { show(i); };
            dots.appendChild(b);
        });
    }
    root.querySelectorAll('.pc-prev, .pc-next').forEach(function (b) {
        b.onclick = function () { show(cur + (b.classList.contains('pc-next') ? 1 : -1)); };
    });
    all.forEach(function (el) { el.onclick = function () { show(list.indexOf(el)); }; });
    root.querySelectorAll('.pc-tabs button').forEach(function (tab) {
        tab.onclick = function () {
            root.querySelectorAll('.pc-tabs button').forEach(function (t) { t.classList.toggle('on', t === tab); });
            list = all.filter(function (el) { return !tab.dataset.cat || el.dataset.cat === tab.dataset.cat; });
            show(0);
        };
    });
    show(0);
})(document.currentScript.previousElementSibling.querySelector('.pc'));
</script>
@endif
