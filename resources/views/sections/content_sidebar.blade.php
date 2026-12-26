@php
    use App\Sections\Html;
    use App\Sections\Instagram;
    $items = array_values(array_filter((array) ($content['menu_items'] ?? []), 'is_array'));
    $here = '/'.trim(request()->path(), '/');
    $pages = \App\Models\Page::published()->get()->keyBy('slug');
    $embed = ($content['show_instagram'] ?? true) ? Instagram::embedUrl($content['instagram_url'] ?? null) : null;
    $phone = (string) ($content['contact_phone'] ?? '');
@endphp
<div class="cs">
    <aside class="cs-side">
        @if ($items)
            <nav class="cs-menu" aria-label="{{ Html::t($content, 'menu_title') }}">
                <h3>{{ Html::t($content, 'menu_title') }}</h3>
                <ul>
                    @foreach ($items as $it)
                        @php
                            // Tujuan menu = halaman yang dipilih admin (berdasarkan slug). Jika halamannya belum ada
                            // atau belum tayang, item tampil abu-abu tanpa tautan; otomatis aktif saat halamannya dibuat.
                            $pg = filled($it['page'] ?? null) ? ($pages[$it['page']] ?? null) : null;
                            $href = $pg ? $pg->publicUrl() : (filled($it['url'] ?? null) ? Html::url($it['url']) : '#'); // 'url' = data lama
                            $linked = $href !== '#';
                            $path = '/'.trim((string) parse_url($href, PHP_URL_PATH), '/');
                            $active = $linked && $path === $here;
                        @endphp
                        @if ($linked)
                            <li class="{{ $active ? 'is-active' : '' }}">
                                <a href="{{ $href }}" @if ($active) aria-current="page" @endif>
                                    <span>{{ Html::t($it, 'label') }}</span><i aria-hidden="true">&rarr;</i>
                                </a>
                            </li>
                        @else
                            <li class="is-off"><span>{{ Html::t($it, 'label') }}</span></li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($phone !== '')
            <a class="cs-call" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                <span class="cs-call-ico"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg></span>
                <span><small>{{ Html::t($content, 'contact_label') }}</small><strong>{{ $phone }}</strong></span>
            </a>
        @endif

        @if ($embed)
            <div class="cs-ig"><iframe src="{{ $embed }}" title="Instagram" loading="lazy" scrolling="no" allowtransparency="true"></iframe></div>
        @endif
    </aside>

    <div class="cs-body rich">{!! Html::clean((string) Html::t($content, 'body')) !!}</div>
</div>
