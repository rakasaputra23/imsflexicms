<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Pages\Schemas\SectionForm;
use App\Models\SectionType;
use Filament\Actions\Action;
use Filament\Pages\Concerns\HasUnsavedDataChangesAlert;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;

/** Dasar halaman tambah dan edit section. Record halaman ini adalah Page induknya. */
abstract class SectionPage extends Page
{
    use HasUnsavedDataChangesAlert;
    use InteractsWithRecord;

    protected static string $resource = PageResource::class;

    protected string $view = 'filament.pages.section-form';

    public ?array $data = [];

    abstract public function save(): void;

    abstract public function sectionType(): ?SectionType;

    public function form(Schema $schema): Schema
    {
        $type = $this->sectionType();

        return $schema
            ->components($type ? SectionForm::components($type) : [])
            ->statePath('data');
    }

    /** Editor teks kosong menghasilkan "<p></p>"; simpan sebagai null agar fallback bahasa tetap jalan. */
    protected function cleanContent(array $content): array
    {
        return array_map(fn ($value) => match (true) {
            is_array($value) => $this->cleanContent($value),
            $value === '<p></p>' => null,
            default => $value,
        }, $content);
    }

    public function backUrl(): string
    {
        return PageResource::getUrl('edit', ['record' => $this->getRecord()]);
    }

    public function getBreadcrumbs(): array
    {
        return [
            PageResource::getUrl('index') => 'Halaman',
            $this->backUrl() => $this->getRecord()->title,
            $this->getTitle(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')->label('Kembali ke halaman')->icon('heroicon-o-arrow-left')
                ->color('gray')->url($this->backUrl()),
            Action::make('preview')->label('Pratinjau')->icon('heroicon-o-eye')
                ->color('gray')->url(route('pages.preview', $this->getRecord()))->openUrlInNewTab(),
        ];
    }
}
