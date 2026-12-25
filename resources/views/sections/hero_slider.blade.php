@php
    use App\Sections\Html;
    $slides = array_values(array_filter((array) ($content['slides'] ?? []), 'is_array'));
    $seconds = max(0, min(30, (int) ($content['autoplay_seconds'] ?? 6)));
@endphp
<div class="hero-slider" data-autoplay="{{ $seconds }}">
    <div class="hs-stage">
        @forelse ($slides as $i => $slide)
            <div class="hs-slide {{ $i === 0 ? 'is-active' : '' }}">
                @if ($img = Html::media($slide['image'] ?? null))
                    <img class="hs-img" src="{{ $img }}" alt="" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                @endif
                <div class="hs-caption">
                    <div class="container">
                        <span class="hs-badge">{{ Html::t($slide, 'badge') ?: config('app.name') }}</span>
                        <p class="hs-title">{!! nl2br(e((string) Html::t($slide, 'tagline'))) !!}</p>
                        <p class="hs-desc">{{ Html::t($slide, 'description') }}</p>
                        @if (filled(Html::t($slide, 'button_text')))
                            <a class="hs-cta" href="{{ Html::url($slide['button_url'] ?? '#') }}">{{ Html::t($slide, 'button_text') }} &#9993;</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="hs-slide is-active"></div>
        @endforelse
        <span class="hs-wave"></span>
        @if (count($slides) > 1)
            <button type="button" class="hs-btn hs-prev" aria-label="{{ __('site.prev_slide') }}">&#8592;</button>
            <button type="button" class="hs-btn hs-next" aria-label="{{ __('site.next_slide') }}">&#8594;</button>
        @endif
    </div>
</div>
