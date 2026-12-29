<div class="ct-map">
    <span aria-hidden="true">{{ $content['word'] ?? '' }}</span>
    @if (! empty($content['query']))
        <iframe src="https://www.google.com/maps?q={{ urlencode($content['query']) }}&output=embed" title="Peta lokasi" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    @endif
</div>
