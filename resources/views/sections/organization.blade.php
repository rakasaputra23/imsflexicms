@php
    use App\Sections\Html;
    $tabs = [];
    foreach (['structure', 'commissioners', 'directors', 'organs'] as $key) {
        $tabs[$key] = (string) Html::t($content, $key.'_tab');
    }
    $uid = 'org-'.($section->id ?? 0);
@endphp
<div class="cs">
    @include('partials.page-sidebar')

    <div class="cs-body org" data-org>
        <div class="org-tabs" role="tablist">
            @foreach ($tabs as $key => $label)
                <button type="button" role="tab" id="{{ $uid }}-tab-{{ $key }}" aria-controls="{{ $uid }}-{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>

        @foreach ($tabs as $key => $label)
            <div class="org-panel" role="tabpanel" id="{{ $uid }}-{{ $key }}" aria-labelledby="{{ $uid }}-tab-{{ $key }}">
                <h2 class="org-title">{{ $label }}</h2>

                @if ($key === 'structure')
                    @php $img = Html::media($content['structure_image'] ?? null); @endphp
                    @if ($img)
                        <a href="{{ $img }}" target="_blank" rel="noopener"><img class="org-chart" src="{{ $img }}" alt="{{ $label }}"></a>
                    @else
                        <div class="org-empty">{{ $label }}</div>
                    @endif
                @else
                    @php
                        $people = array_values(array_filter((array) ($content[$key] ?? []), fn ($p) => is_array($p) && filled($p['name'] ?? null)));
                        $updated = (string) Html::t($content, $key.'_updated');
                    @endphp
                    @if ($updated !== '')<p class="org-updated">{{ $updated }}</p>@endif

                    <ul class="org-people">
                        @foreach ($people as $p)
                            @php $photo = Html::media($p['photo'] ?? null); @endphp
                            <li class="{{ $loop->first ? 'is-lead' : '' }}">
                                @if ($photo)
                                    <img class="org-photo" src="{{ $photo }}" alt="{{ $p['name'] }}" loading="lazy">
                                @else
                                    <span class="org-photo" aria-hidden="true"></span>
                                @endif
                                <strong>{{ $p['name'] }}</strong>
                                <span>{{ Html::t($p, 'role') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
</div>
