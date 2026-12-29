<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\Schemas\SectionForm;
use App\Models\PageSection;
use App\Models\SectionType;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Livewire\Attributes\Locked;

class EditSection extends SectionPage
{
    #[Locked]
    public int $sectionId;

    public function mount(int|string $record, int|string $section): void
    {
        $this->record = $this->resolveRecord($record);
        static::authorizeResourceAccess();

        // Section harus milik halaman pada URL.
        $model = $this->getRecord()->sections()->findOrFail($section);
        $this->sectionId = $model->getKey();

        $this->form->fill([
            'name' => $model->name,
            'is_visible' => $model->is_visible,
            'content' => ($model->content ?? []) + ($model->type->default_content ?? []),
            'settings' => $model->settings ?? [],
        ]);
    }

    public function section(): PageSection
    {
        return $this->getRecord()->sections()->findOrFail($this->sectionId);
    }

    public function sectionType(): ?SectionType
    {
        return $this->section()->type;
    }

    public function getTitle(): string
    {
        return 'Edit section: '.$this->section()->name;
    }

    public function getSubheading(): ?string
    {
        return ($type = $this->sectionType()) ? SectionForm::describe($type) : null;
    }

    protected function getHeaderActions(): array
    {
        return [
            ...parent::getHeaderActions(),
            Action::make('delete')->label('Hapus section')->icon('heroicon-o-trash')->color('danger')
                ->requiresConfirmation()
                ->modalDescription('Section beserta isinya dihapus permanen dari halaman ini.')
                ->action(function () {
                    $this->section()->delete();
                    $this->rememberData();
                    Notification::make()->success()->title('Section dihapus')->send();
                    $this->redirect($this->backUrl());
                }),
        ];
    }

    public function save(): void
    {
        $section = $this->section();
        $data = $this->form->getState();

        $section->update([
            'name' => $data['name'],
            'is_visible' => $data['is_visible'] ?? false,
            // Key lama yang tidak ada di form tetap dipertahankan.
            'content' => array_replace($section->content ?? [], $this->cleanContent($data['content'] ?? [])),
            'settings' => array_replace($section->settings ?? [], $data['settings'] ?? []),
        ]);

        $this->rememberData();
        Notification::make()->success()->title('Perubahan disimpan')->send();
    }
}
