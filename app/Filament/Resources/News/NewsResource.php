<?php

namespace App\Filament\Resources\News;

use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Filament\Resources\News\Pages\ListNews;
use App\Models\News;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $navigationLabel = 'Berita';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Berita')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                            if ($operation === 'create' && blank($get('slug'))) {
                                $set('slug', Str::slug((string) $state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                        ->helperText('Huruf kecil, angka, dan tanda hubung.'),

                    Select::make('status')
                        ->label('Status')
                        ->options([News::DRAFT => 'Draft', News::PUBLISHED => 'Published'])
                        ->default(News::DRAFT)
                        ->required(),

                    DateTimePicker::make('published_at')
                        ->label('Tanggal tayang')
                        ->helperText('Kosong = otomatis saat pertama kali dipublish.'),

                    FileUpload::make('thumbnail')
                        ->label('Thumbnail')
                        ->image()
                        ->disk('public')
                        ->directory('news')
                        ->columnSpanFull(),
                ]),

            Section::make('Bahasa Indonesia')
                ->columnSpanFull()
                ->schema([
                    Textarea::make('excerpt')->label('Ringkasan')->rows(3)->maxLength(500),
                    RichEditor::make('body')->label('Isi berita'),
                ]),

            Section::make('English (opsional)')
                ->columnSpanFull()
                ->collapsible()
                ->collapsed()
                ->description('Jika kosong, pengunjung berbahasa English melihat versi Indonesia.')
                ->schema([
                    TextInput::make('title_en')->label('Title')->maxLength(255),
                    Textarea::make('excerpt_en')->label('Excerpt')->rows(3)->maxLength(500),
                    RichEditor::make('body_en')->label('Body'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')->label('')->disk('public')->square(),
                TextColumn::make('title')->label('Judul')->searchable()->limit(60),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === News::PUBLISHED ? 'success' : 'warning'),
                TextColumn::make('published_at')->label('Tayang')->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([News::DRAFT => 'Draft', News::PUBLISHED => 'Published']),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNews::route('/'),
            'create' => CreateNews::route('/create'),
            'edit' => EditNews::route('/{record}/edit'),
        ];
    }
}
