<?php

namespace App\Filament\Resources\Pages\RelationManagers;

use App\Models\PageSection;
use App\Models\SectionType;
use App\Sections\FieldFactory;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Section halaman';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('section_type_id')
                ->label('Jenis section')
                ->options(fn () => SectionType::query()->where('status', 'active')->orderBy('name')->pluck('name', 'id')->toArray())
                ->required()
                ->live()
                ->disabled(fn (string $operation): bool => $operation === 'edit')
                ->dehydrated()
                ->afterStateUpdated(function (Get $get, Set $set, $state) {
                    $type = SectionType::find($state);
                    $set('content', $type?->default_content ?? []);
                    if (blank($get('name'))) {
                        $set('name', $type?->name);
                    }
                }),

            TextInput::make('name')->label('Nama layer (internal)')->required()->maxLength(255),

            Toggle::make('is_visible')->label('Tampilkan di website')->default(true),

            Section::make('Konten')
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => filled($get('section_type_id')))
                ->schema(fn (Get $get): array => FieldFactory::components(
                    SectionType::find($get('section_type_id'))?->schema ?? []
                )),

            Section::make('Tampilan')
                ->columnSpanFull()
                ->columns(3)
                ->collapsible()
                ->collapsed()
                ->schema([
                    ColorPicker::make('settings.background')->label('Background'),
                    Select::make('settings.alignment')->label('Alignment')
                        ->options(['left' => 'Kiri', 'center' => 'Tengah', 'right' => 'Kanan']),
                    Select::make('settings.padding')->label('Spacing')
                        ->options(['none' => 'Tanpa', 'small' => 'Kecil', 'medium' => 'Sedang', 'large' => 'Besar'])
                        ->default('medium'),
                ]),
        ]);
    }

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
            ->headerActions([
                CreateAction::make()->mutateDataUsing(function (array $data): array {
                    $data['position'] = (int) PageSection::query()
                        ->where('page_id', $this->getOwnerRecord()->getKey())
                        ->max('position') + 1;
                    $data['schema_version'] = SectionType::find($data['section_type_id'])?->version ?? 1;

                    return $data;
                }),
            ])
            ->recordActions([
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon('heroicon-o-document-duplicate')
                    ->action(function (PageSection $record) {
                        $copy = $record->replicate();
                        $copy->name = $record->name.' (salinan)';
                        $copy->position = (int) PageSection::query()
                            ->where('page_id', $record->page_id)
                            ->max('position') + 1;
                        $copy->save();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
