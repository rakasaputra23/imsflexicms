<?php

namespace App\Filament\Resources\NavigationMenus\RelationManagers;

use App\Models\NavigationItem;
use App\Models\Page;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item menu';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')->label('Label (Indonesia)')->required()->maxLength(255),
            TextInput::make('label_en')->label('Label (English)')->maxLength(255),

            Select::make('parent_id')
                ->label('Induk (kosong = item utama)')
                ->options(fn () => NavigationItem::query()
                    ->where('navigation_menu_id', $this->getOwnerRecord()->getKey())
                    ->whereNull('parent_id')
                    ->orderBy('position')
                    ->pluck('label', 'id')
                    ->toArray())
                ->placeholder('— Item utama —'),

            Select::make('page_id')
                ->label('Halaman internal')
                ->options(fn () => Page::query()->orderBy('title')->pluck('title', 'id')->toArray())
                ->searchable()
                ->placeholder('— Pakai URL manual —'),

            TextInput::make('url')->label('URL manual')->helperText('Dipakai jika halaman internal tidak dipilih. Contoh: /berita atau https://…'),

            Toggle::make('opens_in_new_tab')->label('Buka di tab baru'),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->columns([
                TextColumn::make('label')->label('Label'),
                TextColumn::make('parent.label')->label('Induk')->placeholder('—'),
                TextColumn::make('page.title')->label('Halaman')->placeholder('URL manual'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->reorderable('position')
            ->defaultSort('position')
            ->headerActions([
                CreateAction::make()->mutateDataUsing(function (array $data): array {
                    $data['position'] = (int) NavigationItem::query()
                        ->where('navigation_menu_id', $this->getOwnerRecord()->getKey())
                        ->max('position') + 1;

                    return $data;
                }),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
