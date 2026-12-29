<x-filament-panels::page>
    @if ($this->sectionType())
        <form wire:submit="save">
            {{ $this->form }}

            <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1.5rem">
                <x-filament::button type="submit" wire:loading.attr="disabled" wire:target="save">Simpan</x-filament::button>
                <x-filament::button tag="a" color="gray" :href="$this->backUrl()">Batal</x-filament::button>
            </div>
        </form>
    @else
        <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(16rem,1fr))">
            @forelse ($this->types() as $type)
                <a href="{{ \App\Filament\Resources\Pages\PageResource::getUrl('sections.create', ['record' => $this->getRecord()]) }}?type={{ $type->id }}">
                    <x-filament::section style="height:100%">
                        <x-slot name="heading">{{ $type->name }}</x-slot>
                        <p>{{ \App\Filament\Resources\Pages\Schemas\SectionForm::describe($type) }}</p>
                    </x-filament::section>
                </a>
            @empty
                <p>Belum ada jenis section yang aktif.</p>
            @endforelse
        </div>
    @endif

</x-filament-panels::page>
