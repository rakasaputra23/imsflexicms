@php
    use App\Sections\Html;
    $avatar = Html::media($content['avatar'] ?? null);
    $url = Html::url($content['url'] ?? '#');
@endphp
<div class="sf">
    <h2>{{ $content['heading'] ?? '' }}</h2>
    <div class="sf-card">
        <a class="sf-head" href="{{ $url }}">
            <span class="sf-ring">@if ($avatar)<img src="{{ $avatar }}" alt="">@else<i></i>@endif</span>
            <span>
                <strong>{{ $content['username'] ?? '' }}</strong>
                <span>{{ $content['name'] ?? '' }}</span>
                @if (! empty($content['followers']))<small>{{ $content['followers'] }} pengikut</small>@endif
                @if (! empty($content['post_count']))<small>{{ $content['post_count'] }} kiriman</small>@endif
            </span>
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#d62976" stroke-width="2" aria-label="Instagram"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
        </a>
        <div class="sf-grid">
            @foreach (array_slice((array) ($content['posts'] ?? []), 0, 6) as $post)
                @if ($src = Html::media($post['image'] ?? null))
                    <a href="{{ Html::url($post['url'] ?? '#') }}"><img src="{{ $src }}" alt="" loading="lazy"></a>
                @endif
            @endforeach
        </div>
    </div>
</div>
