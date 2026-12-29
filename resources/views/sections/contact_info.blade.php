@php
    use App\Sections\Html;
    $icons = [
        'lokasi' => '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'email' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'telepon' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
    ];
@endphp
<div class="container ct">
    <div class="ct-top">
        <div>
            <span class="ct-badge">{{ Html::t($content, 'badge') }}</span>
            <h2>{{ Html::t($content, 'heading') }}</h2>
        </div>
        <p>{{ Html::t($content, 'intro') }}</p>
    </div>
    <div class="ct-grid">
        @foreach ((array) ($content['blocks'] ?? []) as $b)
            <div>
                <h3><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">{!! $icons[$b['icon'] ?? ''] ?? $icons['lokasi'] !!}</svg>{{ Html::t($b, 'title') }}</h3>
                <p>{!! nl2br(e($b['text'] ?? '')) !!}</p>
            </div>
        @endforeach
    </div>
</div>
