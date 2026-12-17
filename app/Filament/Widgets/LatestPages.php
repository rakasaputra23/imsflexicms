<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestPages extends TableWidget
{
    protected static ?string $heading = 'Aktivitas terbaru';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Page::query()->latest('updated_at')->limit(5))
            ->columns([
                TextColumn::make('title')->label('Halaman'),
                TextColumn::make('status')->badge(),
                TextColumn::make('updated_at')->label('Diubah')->since(),
            ])
            ->paginated(false);
    }
}
