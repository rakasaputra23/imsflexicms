<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable(),
                TextColumn::make('slug')->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Page::PUBLISHED => 'success',
                        Page::ARCHIVED => 'gray',
                        default => 'warning',
                    }),
                IconColumn::make('is_homepage')->label('Home')->boolean(),
                TextColumn::make('updated_at')->label('Diubah')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    Page::DRAFT => 'Draft',
                    Page::PUBLISHED => 'Published',
                    Page::ARCHIVED => 'Archived',
                ]),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Pratinjau')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Page $record): string => route('pages.preview', $record))
                    ->openUrlInNewTab(),
                Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-o-arrow-up-circle')
                    ->color('success')
                    ->visible(fn (Page $record): bool => $record->status !== Page::PUBLISHED)
                    ->action(fn (Page $record) => $record->update(['status' => Page::PUBLISHED])),
                Action::make('unpublish')
                    ->label('Unpublish')
                    ->icon('heroicon-o-arrow-down-circle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (Page $record): bool => $record->status === Page::PUBLISHED)
                    ->action(fn (Page $record) => $record->update(['status' => Page::DRAFT])),
                EditAction::make(),
                DeleteAction::make()->hidden(fn (Page $record): bool => $record->is_homepage),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            // Homepage tidak bisa ikut terhapus lewat bulk delete
            ->checkIfRecordIsSelectableUsing(fn (Page $record): bool => ! $record->is_homepage);
    }
}
