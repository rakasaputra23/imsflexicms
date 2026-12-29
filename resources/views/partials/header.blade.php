@php
    $logo = \App\Sections\Html::media($site['logo'] ?? null);
    $isId = app()->getLocale() === 'id';
    $here = rtrim(url()->current(), '/');
    $isHere = fn ($m) => rtrim(url($m->href()), '/') === $here;
@endphp
<header class="site-header {{ ($overlayHeader ?? false) ? 'is-overlay' : '' }}">
    {{-- Menu mobile berbasis checkbox: berfungsi tanpa JavaScript. --}}
    <input type="checkbox" id="nav-toggle" class="nav-check" tabindex="-1" aria-hidden="true">

    <a class="brand" href="{{ url('/') }}">
        @if ($logo)
            <img src="{{ $logo }}" alt="{{ config('app.name') }}">
        @else
            <span class="brand-text">INKA <em>Multi Solusi</em></span>
        @endif
    </a>

    <nav class="main-nav" aria-label="Menu utama">
        <label for="nav-toggle" class="nav-backdrop" aria-hidden="true"></label>
        <label for="nav-toggle" class="nav-close" role="button" tabindex="0" aria-label="Tutup menu">
            <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>
        </label>
        <div class="nav-panel">
            <ul class="nav-list">
                @foreach ($headerMenu as $item)
                    @php
                        $kids = $item->children;
                        $current = $isHere($item) || $kids->contains(fn ($c) => $isHere($c));
                    @endphp
                    <li class="{{ $kids->isNotEmpty() ? 'has-sub' : '' }} {{ $current ? 'is-current' : '' }}">
                        <a href="{{ $item->href() }}" @if ($item->opens_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $item->localizedLabel() }}@if ($kids->isNotEmpty()) <i class="caret"></i>@endif
                        </a>
                        @if ($kids->isNotEmpty())
                            <input type="checkbox" id="sub-{{ $loop->index }}" class="sub-check" tabindex="-1" aria-hidden="true">
                            <label for="sub-{{ $loop->index }}" class="sub-toggle" role="button" tabindex="0" aria-label="{{ $item->localizedLabel() }}">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </label>
                            <ul class="sub">
                                @foreach ($kids as $child)
                                    <li class="{{ $isHere($child) ? 'is-current' : '' }}">
                                        <a href="{{ $child->href() }}" @if ($child->opens_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $child->localizedLabel() }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    {{-- Pengalih bahasa: ikon globe, daftar bahasa muncul saat disorot / diklik --}}
    <div class="lang">
        <button type="button" class="lang-btn" aria-haspopup="true" aria-expanded="false" aria-label="{{ $isId ? 'Bahasa' : 'Language' }}">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5c3 3.3 3 15.7 0 19M12 2.5c-3 3.3-3 15.7 0 19"/></svg>
        </button>
        <ul class="lang-menu">
            <li><a href="{{ route('lang.switch', 'id') }}" hreflang="id" @if ($isId) aria-current="true" @endif><img src="{{ asset('img/flags/id.svg') }}" alt="" width="20" height="15"> Indonesia</a></li>
            <li><a href="{{ route('lang.switch', 'en') }}" hreflang="en" @if (! $isId) aria-current="true" @endif><img src="{{ asset('img/flags/us.svg') }}" alt="" width="20" height="15"> English</a></li>
        </ul>
    </div>

    <label for="nav-toggle" class="nav-burger" role="button" tabindex="0" aria-label="Menu"><span></span></label>
</header>
