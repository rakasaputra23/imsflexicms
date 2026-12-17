@php
    $logo = \App\Sections\Html::media($site['logo'] ?? null);
    $isId = app()->getLocale() === 'id';
@endphp
<header class="site-header {{ ($overlayHeader ?? false) ? 'is-overlay' : '' }}">
    <div class="header-top">
        <a class="brand" href="{{ url('/') }}">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ config('app.name') }}">
            @else
                <span class="brand-text">INKA <em>Multi Solusi</em></span>
            @endif
        </a>
    </div>

    {{-- Pengalih bahasa: menampilkan bendera bahasa aktif, klik untuk berganti --}}
    <a class="lang-switch" href="{{ route('lang.switch', $isId ? 'en' : 'id') }}"
       title="{{ $isId ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}"
       aria-label="{{ $isId ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}">
        @if ($isId)
            <svg viewBox="0 0 32 32" width="22" height="22" aria-hidden="true">
                <clipPath id="flag-id"><circle cx="16" cy="16" r="15"/></clipPath>
                <g clip-path="url(#flag-id)"><rect width="32" height="16" fill="#e70011"/><rect y="16" width="32" height="16" fill="#fff"/></g>
            </svg>
        @else
            <svg viewBox="0 0 32 32" width="22" height="22" aria-hidden="true">
                <clipPath id="flag-en"><circle cx="16" cy="16" r="15"/></clipPath>
                <g clip-path="url(#flag-en)">
                    <rect width="32" height="32" fill="#012169"/>
                    <path d="M0 0L32 32M32 0L0 32" stroke="#fff" stroke-width="5"/>
                    <path d="M0 0L32 32M32 0L0 32" stroke="#c8102e" stroke-width="2"/>
                    <path d="M16 0V32M0 16H32" stroke="#fff" stroke-width="8"/>
                    <path d="M16 0V32M0 16H32" stroke="#c8102e" stroke-width="4.5"/>
                </g>
            </svg>
        @endif
    </a>

    <nav class="main-nav" aria-label="Menu utama">
        <input type="checkbox" id="nav-toggle" class="nav-check">
        <label for="nav-toggle" class="nav-burger" aria-label="Menu"><span></span></label>
        <ul class="nav-list">
            @foreach ($headerMenu as $item)
                @php $kids = $item->children; @endphp
                <li class="{{ $kids->isNotEmpty() ? 'has-sub' : '' }}">
                    <a href="{{ $item->href() }}" @if ($item->opens_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                        {{ $item->localizedLabel() }}@if ($kids->isNotEmpty()) <i class="caret"></i>@endif
                    </a>
                    @if ($kids->isNotEmpty())
                        <ul class="sub">
                            @foreach ($kids as $child)
                                <li>
                                    <a href="{{ $child->href() }}" @if ($child->opens_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $child->localizedLabel() }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
</header>
