<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Page;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Halaman')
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
                        // Slug sistem yang sudah dimiliki halaman ini (mis. 'berita') tetap boleh disimpan.
                        ->notIn(fn (?Page $record): array => array_values(array_diff(Page::RESERVED_SLUGS, [$record?->slug])))
                        ->helperText('Huruf kecil, angka, dan tanda hubung. Contoh: tentang-kami'),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            Page::DRAFT => 'Draft',
                            Page::PUBLISHED => 'Published',
                            Page::ARCHIVED => 'Archived',
                        ])
                        ->default(Page::DRAFT)
                        ->required(),

                    Toggle::make('is_homepage')
                        ->label('Jadikan homepage')
                        ->helperText('Hanya satu halaman yang bisa menjadi homepage. Homepage baru menggantikan yang lama.'),
                ]),

            Section::make('SEO')
                ->columnSpanFull()
                ->columns(2)
                ->collapsible()
                ->schema([
                    TextInput::make('seo_title')->label('Meta title')->maxLength(70),
                    TextInput::make('seo_meta.canonical_url')->label('Canonical URL')->url(),
                    Textarea::make('seo_description')
                        ->label('Meta description')
                        ->maxLength(160)
                        ->columnSpanFull(),
                    FileUpload::make('seo_meta.og_image')
                        ->label('Open Graph image')
                        ->image()
                        ->disk('public')
                        ->directory('seo')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
