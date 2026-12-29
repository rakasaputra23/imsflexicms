@php
    use App\Sections\Html;
    $items = array_values(array_filter((array) ($content['items'] ?? []), 'is_array'));
    $products = \App\Sections\Products::all();
    $email = \App\Models\SiteSetting::map()['office_email'] ?? null;
@endphp
<div class="ps-panel">
    <div class="container">
        <div class="ps-head">
            <div>
                @if (filled(Html::t($content, 'heading')))
                    <span class="chip">{{ Html::t($content, 'heading') }}</span>
                @endif
                <h2>{{ __('site.products_title') }}</h2>
            </div>
            <p>{{ __('site.products_intro') }}</p>
            <div class="ps-nav">
                <button type="button" class="ps-btn" data-dir="-1" aria-label="{{ __('site.prev_slide') }}">&#8249;</button>
                <button type="button" class="ps-btn" data-dir="1" aria-label="{{ __('site.next_slide') }}">&#8250;</button>
            </div>
        </div>

        <div class="ps-track">
            @foreach ($items as $it)
                @php
                    $img = Html::media($it['image'] ?? null);
                    $title = (string) Html::t($it, 'title');
                    $category = (string) Html::t($it, 'category');
                @endphp
                <a class="ps-card" href="{{ ! empty($it['product']) && isset($products[$it['product']]) ? route('product.show', $it['product']) : Html::url($it['url'] ?? '#') }}">
                    @if ($img)<img src="{{ $img }}" alt="{{ $title }}" loading="lazy">@endif
                    @if ($category !== '')<span class="ps-badge">{{ $category }}</span>@endif
                    <span class="ps-rank" aria-hidden="true">
                        <svg viewBox="0 0 48 64" width="46" height="62" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><circle cx="24" cy="22" r="19"/><path d="M12 38v23l12-7 12 7V38"/></svg>
                        <b>{{ $loop->iteration }}</b>
                    </span>
                    <span class="ps-info">
                        <span class="ps-text">
                            <strong>{{ $title }}</strong>
                            <small>{{ __('site.more') }}</small>
                        </span>
                        <span class="ps-go" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg></span>
                    </span>
                </a>
            @endforeach
        </div>

        @if ($email)
            <p class="ps-cta">&#9993; {{ __('site.collab') }} <a href="mailto:{{ $email }}">{{ __('site.contact_now') }}</a></p>
        @endif
    </div>
</div>
