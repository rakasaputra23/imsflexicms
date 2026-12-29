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
                    <span class="ps-info">
                        <strong>{{ $title }}</strong>
                        <small>{{ __('site.more') }}</small>
                    </span>
                </a>
            @endforeach
        </div>

        @if ($email)
            <p class="ps-cta">&#9993; {{ __('site.collab') }} <a href="mailto:{{ $email }}">{{ __('site.contact_now') }}</a></p>
        @endif
    </div>
</div>
