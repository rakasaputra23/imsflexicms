<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\Schemas\SectionForm;
use App\Models\SectionType;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Livewire\Attributes\Locked;

class CreateSection extends SectionPage
{
    #[Locked]
    public ?int $typeId = null;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        static::authorizeResourceAccess();

        $type = $this->types()->firstWhere('id', (int) request()->query('type'));

        if ($type) {
            $this->typeId = $type->id;
            $this->form->fill([
                'name' => $type->name,
                'is_visible' => true,
                'content' => $type->default_content ?? [],
                'settings' => ['padding' => 'medium'],
            ]);
        }
    }

    public function types(): Collection
    {
        return SectionType::query()->where('status', 'active')->orderBy('name')->get();
    }

    public function sectionType(): ?SectionType
    {
        return $this->typeId ? SectionType::find($this->typeId) : null;
    }

    public function getTitle(): string
    {
        return $this->typeId ? 'Tambah section: '.$this->sectionType()->name : 'Pilih jenis section';
    }

    public function getSubheading(): ?string
    {
        return $this->typeId
            ? SectionForm::describe($this->sectionType())
            : 'Klik salah satu kartu. Section baru diletakkan paling bawah dan urutannya bisa digeser nanti.';
    }

    public function save(): void
    {
        $type = $this->sectionType();
        abort_unless((bool) $type, 404);

        $data = $this->form->getState();

        $this->getRecord()->sections()->create([
            'section_type_id' => $type->id,
            'name' => $data['name'],
            'is_visible' => $data['is_visible'] ?? true,
            'content' => array_replace($type->default_content ?? [], $this->cleanContent($data['content'] ?? [])),
            'settings' => $data['settings'] ?? [],
            'position' => (int) $this->getRecord()->sections()->max('position') + 1,
            'schema_version' => $type->version ?? 1,
        ]);

        $this->rememberData();
        Notification::make()->success()->title('Section ditambahkan')->send();
        $this->redirect($this->backUrl());
    }
}
