<h2>{{ $content['heading'] ?? '' }}</h2>
@if (! empty($content['description']))
    <p>{!! nl2br(e($content['description'])) !!}</p>
@endif
<div class="grid">
    @foreach (($content['items'] ?? []) as $item)
        <div class="card">
            <h3>{{ $item['title'] ?? '' }}</h3>
            <p>{!! nl2br(e($item['description'] ?? '')) !!}</p>
        </div>
    @endforeach
</div>
