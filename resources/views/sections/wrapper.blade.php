<section class="sec pad-{{ $padding }}" data-section="{{ $section->type->slug }}" style="{{ $style }}">
    @if ($fullWidth ?? false)
        {!! $inner !!}
    @else
        <div class="container" style="text-align: {{ $alignment }}">
            {!! $inner !!}
        </div>
    @endif
</section>
