@php
    use App\Sections\Html;

    $items = array_values(array_filter((array) ($content['items'] ?? []), fn ($r) => is_array($r) && filled($r['name'] ?? null)));
    $flagOf = function (array $it): string {
        $flag = Html::media($it['flag'] ?? null);

        return $flag
            ? '<img src="'.e($flag).'" alt="" loading="lazy">'
            : '<b>'.e(mb_strtoupper(mb_substr((string) Html::t($it, 'name'), 0, 1))).'</b>';
    };
@endphp
<div class="wm" data-wm data-autoplay="6">
    <div class="container">
        <h2>{{ __('site.world_map_title') }}</h2>

        @if ($items)
            <div class="wm-stage">
                <button type="button" class="wm-nav wm-prev" aria-label="{{ __('site.prev_slide') }}">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 12H4M10 6l-6 6 6 6"/></svg>
                </button>

                <div class="wm-slides" aria-live="polite">
                    @foreach ($items as $i => $it)
                        <article class="wm-slide" @if ($i > 0) hidden @endif>
                            <span class="wm-flag wm-flag-lg">{!! $flagOf($it) !!}</span>
                            <div class="wm-text">
                                <h3>{{ Html::t($it, 'name') }}</h3>
                                @if (filled(Html::t($it, 'description')))<p>{{ Html::t($it, 'description') }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <button type="button" class="wm-nav wm-next" aria-label="{{ __('site.next_slide') }}">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
                </button>
            </div>

            <div class="wm-cards">
                @foreach ($items as $i => $it)
                    <button type="button" class="wm-card {{ $i === 0 ? 'is-active' : '' }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
                        <span class="wm-card-main">
                            <span class="wm-flag wm-flag-sm">{!! $flagOf($it) !!}</span>
                            <span class="wm-card-name">{{ Html::t($it, 'name') }}</span>
                        </span>
                        <span class="wm-bar"><i></i></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</div>
