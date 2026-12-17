{{-- Renderer generik untuk section type kustom: dibangun dari schema, semua output di-escape --}}
@foreach (($type->schema ?? []) as $field)
    @php
        $key = $field['key'] ?? null;
        $value = $key ? ($content[$key] ?? null) : null;
        $ftype = $field['type'] ?? 'text';
    @endphp
    @continue(blank($value) && $ftype !== 'boolean')

    @switch($ftype)
        @case('text')
            @if ($key === 'heading')<h2>{{ $value }}</h2>@else<p>{{ $value }}</p>@endif
            @break
        @case('textarea')
            <p>{!! nl2br(e($value)) !!}</p>
            @break
        @case('richtext')
            <div class="rich">{!! \App\Sections\Html::clean($value) !!}</div>
            @break
        @case('image')
            @if ($src = \App\Sections\Html::media($value))<img src="{{ $src }}" alt="" loading="lazy">@endif
            @break
        @case('gallery')
            <div class="grid">
                @foreach ((array) $value as $g)
                    @if ($src = \App\Sections\Html::media($g))<img src="{{ $src }}" alt="" loading="lazy">@endif
                @endforeach
            </div>
            @break
        @case('url')
            <a href="{{ \App\Sections\Html::url($value) }}" rel="noopener noreferrer">{{ $field['label'] ?? $value }}</a>
            @break
        @case('repeater')
            <div class="grid">
                @foreach ((array) $value as $item)
                    <div class="card">
                        @foreach (($field['fields'] ?? []) as $sub)
                            @php $sv = $item[$sub['key'] ?? ''] ?? null; @endphp
                            @continue(blank($sv))
                            @if (($sub['type'] ?? 'text') === 'image')
                                @if ($src = \App\Sections\Html::media($sv))<img src="{{ $src }}" alt="" loading="lazy">@endif
                            @elseif (($sub['type'] ?? 'text') === 'url')
                                <a href="{{ \App\Sections\Html::url($sv) }}" rel="noopener noreferrer">{{ $sub['label'] ?? $sv }}</a>
                            @else
                                <p>{{ is_scalar($sv) ? $sv : '' }}</p>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
            @break
        @default
            @if (is_scalar($value))<p>{{ $value }}</p>@endif
    @endswitch
@endforeach
