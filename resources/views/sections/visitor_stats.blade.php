<div class="vs">
    @foreach ((array) ($content['items'] ?? []) as $it)
        <div><strong>{{ $it['value'] ?? '' }}</strong><span>{{ $it['label'] ?? '' }}</span></div>
    @endforeach
</div>
