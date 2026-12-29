<?php

namespace App\Filament\Resources\Pages\RelationManagers;

use App\Filament\Resources\Pages\PageResource;
use App\Models\PageSection;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Section halaman';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Layer'),
                TextColumn::make('type.name')->label('Jenis')->badge(),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->reorderable('position')
            ->defaultSort('position')
            ->description('Urutan di sini sama dengan urutan di website. Klik baris untuk mengedit isinya, atau pakai tombol urutkan untuk menggeser.')
            ->emptyStateHeading('Belum ada section')
            ->emptyStateDescription('Klik "Tambah section" untuk mulai mengisi halaman ini.')
            ->recordUrl(fn (PageSection $record): string => $this->editUrl($record))
            ->headerActions([
                Action::make('addSection')
                    ->label('Tambah section')
                    ->icon('heroicon-o-plus')
                    ->url(fn (): string => PageResource::getUrl('sections.create', ['record' => $this->getOwnerRecord()])),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (PageSection $record): string => $this->editUrl($record)),
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon('heroicon-o-document-duplicate')
                    ->action(function (PageSection $record) {
                        $copy = $record->replicate();
                        $copy->name = Str::limit($record->name, 240, '').' (salinan)';
                        $copy->position = (int) PageSection::query()
                            ->where('page_id', $record->page_id)
                            ->max('position') + 1;
                        $copy->save();
                    }),
                DeleteAction::make(),
            ]);
    }

    private function editUrl(PageSection $record): string
    {
        return PageResource::getUrl('sections.edit', ['record' => $this->getOwnerRecord(), 'section' => $record]);
    }
}
