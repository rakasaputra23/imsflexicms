@php
    use App\Sections\Html;
    $slides = array_values(array_filter((array) ($content['slides'] ?? []), 'is_array'));
    $cats = array_values(array_filter((array) ($content['categories'] ?? []), 'is_array'));
    $seconds = max(0, min(30, (int) ($content['autoplay_seconds'] ?? 6)));
@endphp
<div class="hero-slider" data-autoplay="{{ $seconds }}">
    <div class="hs-stage">
        @forelse ($slides as $i => $slide)
            @php $img = Html::media($slide['image'] ?? null); $tagline = (string) Html::t($slide, 'tagline'); @endphp
            <div class="hs-slide {{ $i === 0 ? 'is-active' : '' }}">
                @if ($img)
                    <img class="hs-img" src="{{ $img }}" alt="" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                @endif
                @if ($tagline !== '')
                    <div class="hs-tagline"><p>{!! nl2br(e($tagline)) !!}</p></div>
                @endif
            </div>
        @empty
            <div class="hs-slide is-active"></div>
        @endforelse

        <span class="hs-shape s1"></span>
        <span class="hs-shape s2"></span>

        @if (count($slides) > 1)
            <button type="button" class="hs-btn hs-prev" aria-label="{{ __('site.prev_slide') }}">&#8592;</button>
            <button type="button" class="hs-btn hs-next" aria-label="{{ __('site.next_slide') }}">&#8594;</button>
        @endif
    </div>

    @if ($cats)
        <div class="hs-bar">
            <div class="hs-cats">
                @foreach ($cats as $cat)
                    @php $ico = Html::media($cat['icon'] ?? null); @endphp
                    <a class="hs-cat" href="{{ Html::url($cat['url'] ?? '#') }}">
                        <span class="hs-ico">
                            @if ($ico)
                                <img src="{{ $ico }}" alt="" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="3" width="14" height="14" rx="3"/><path d="M5 11h14M8 21l2-4M16 21l-2-4"/><circle cx="9" cy="14" r=".5"/><circle cx="15" cy="14" r=".5"/></svg>
                            @endif
                        </span>
                        <span>{{ Html::t($cat, 'label') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
