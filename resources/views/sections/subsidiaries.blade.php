@php
    use App\Sections\Html;
    $intro = (string) Html::t($content, 'intro');
    $companies = array_values(array_filter((array) ($content['companies'] ?? []), fn ($c) => is_array($c) && filled($c['name'] ?? null)));
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="cs-body">
        @if ($intro !== '')<p>{{ $intro }}</p>@endif

        @foreach ($companies as $c)
            @php $logo = Html::media($c['logo'] ?? null); @endphp
            <article class="sub-co">
                @if ($logo)
                    <img class="sub-logo" src="{{ $logo }}" alt="{{ $c['name'] }}" loading="lazy">
                @else
                    <h2>{{ $c['name'] }}</h2>
                @endif

                <div class="rich">{!! Html::clean((string) Html::t($c, 'body')) !!}</div>

                @foreach (['komisaris' => __('site.commissioners'), 'direksi' => __('site.directors')] as $group => $title)
                    @php
                        $people = array_filter((array) ($c[$group] ?? []), fn ($p) => is_array($p) && filled($p['name'] ?? null));
                    @endphp
                    @if ($people)
                        <h3>{{ $title }}</h3>
                        <table class="sub-people">
                            @foreach ($people as $p)
                                <tr><td>{{ $p['role'] ?? '' }}</td><td>:</td><td>{{ $p['name'] }}</td></tr>
                            @endforeach
                        </table>
                    @endif
                @endforeach
            </article>
        @endforeach
    </div>
</div>
