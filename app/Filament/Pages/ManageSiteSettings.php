<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Pengaturan global situs: logo, footer, sosial media, dan alamat kantor. */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $title = 'Pengaturan Situs';

    protected string $view = 'filament.pages.manage-site-settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::map());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Logo & footer')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('site'),
                        FileUpload::make('footer_bg')->label('Gambar latar footer')->image()->disk('public')->directory('site'),
                        TextInput::make('footer_copyright')->label('Teks hak cipta')->maxLength(255)->columnSpanFull(),
                    ]),

                Section::make('Sosial media')
                    ->columnSpanFull()
                    ->columns(2)
                    ->description('Ikon tampil di footer hanya jika URL diisi.')
                    ->schema([
                        TextInput::make('social_facebook')->label('Facebook')->url(),
                        TextInput::make('social_twitter')->label('Twitter / X')->url(),
                        TextInput::make('social_instagram')->label('Instagram')->url(),
                        TextInput::make('social_linkedin')->label('LinkedIn')->url(),
                    ]),

                Section::make('Kantor pusat')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('office_title')->label('Judul')->maxLength(255)->columnSpanFull(),
                        Textarea::make('office_address')->label('Alamat')->rows(2)->columnSpanFull(),
                        TextInput::make('office_phone')->label('Telepon'),
                        TextInput::make('office_email')->label('Email')->email(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        SiteSetting::put($this->form->getState());

        Notification::make()->title('Pengaturan tersimpan')->success()->send();
    }
}
