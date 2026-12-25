@php
    use App\Sections\Html;
    $logo = Html::media($site['logo'] ?? null);
    $socials = [
        'facebook' => 'f', 'twitter' => 'X', 'instagram' => 'ig', 'linkedin' => 'in',
    ];
@endphp
<footer class="site-footer">
    {{-- Logo footer jadi putih; bagian putih pada logo asli dibuat tembus pandang. --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <filter id="footer-logo-white" color-interpolation-filters="sRGB">
            <feColorMatrix type="matrix" values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 -1.2 0 1.2 0"/>
        </filter>
    </svg>
    <div class="footer-overlay">
        <div class="container footer-grid">
            <div class="footer-brand">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ config('app.name') }}" class="footer-logo">
                @else
                    <span class="brand-text brand-text-light">INKA <em>Multi Solusi</em></span>
                @endif
                @if (! empty($site['footer_copyright']))
                    <p class="copyright">{{ $site['footer_copyright'] }}</p>
                @endif
                <div class="socials">
                    @foreach ($socials as $key => $glyph)
                        @if (! empty($site['social_'.$key]))
                            <a href="{{ Html::url($site['social_'.$key]) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($key) }}">
                                @if ($key === 'instagram')
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r="1" fill="currentColor"/></svg>
                                @else
                                    <span aria-hidden="true">{{ $glyph }}</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="footer-main">
                <div class="footer-cols">
                    @foreach ($footerMenu as $col)
                        <div>
                            <h4>{{ $col->localizedLabel() }}</h4>
                            <ul>
                                @foreach ($col->children as $link)
                                    <li><a href="{{ $link->href() }}">{{ $link->localizedLabel() }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                @if (! empty($site['office_title']) || ! empty($site['office_address']))
                    <div class="footer-office">
                        @if (! empty($site['office_title']))<h4>{{ $site['office_title'] }}</h4>@endif
                        @if (! empty($site['office_address']))<p>{{ $site['office_address'] }}</p>@endif
                        @if (! empty($site['office_phone']))<p>Phone: {{ $site['office_phone'] }}</p>@endif
                        @if (! empty($site['office_email']))<p>Email: {{ $site['office_email'] }}</p>@endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</footer>
