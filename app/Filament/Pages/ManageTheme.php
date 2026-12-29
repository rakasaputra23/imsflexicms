<?php

namespace App\Filament\Pages;

use App\Models\Theme;
use App\Sections\ThemeStyles;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Warna, font, dan ukuran tampilan website publik. */
class ManageTheme extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-swatch';

    protected static ?string $navigationLabel = 'Tema';

    protected static string|\UnitEnum|null $navigationGroup = 'Tampilan';

    protected static ?string $title = 'Tema website';

    protected string $view = 'filament.pages.manage-theme';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(ThemeStyles::values());
    }

    public function getSubheading(): ?string
    {
        return 'Berlaku untuk seluruh halaman publik setelah disimpan. Tampilan panel admin tidak ikut berubah.';
    }

    public function form(Schema $schema): Schema
    {
        $color = fn (string $key, string $label, string $help) => ColorPicker::make($key)
            ->label($label)->helperText($help)->required()->regex('/^#[0-9a-fA-F]{6}$/')
            ->validationMessages(['regex' => 'Isi dengan format #rrggbb, contoh #17234a.']);

        $number = fn (string $key, string $label, string $help, int $min, int $max) => TextInput::make($key)
            ->label($label)->helperText($help)->required()->integer()->minValue($min)->maxValue($max)->suffix('px');

        return $schema
            ->components([
                Section::make('Warna')
                    ->description('Teks di atas warna utama, panel, dan footer berwarna putih, jadi pilih warna yang cukup gelap.')
                    ->columnSpanFull()->columns(3)
                    ->schema([
                        $color('primary', 'Warna utama', 'Tombol, label, dan tautan.'),
                        $color('primary_dark', 'Warna utama gelap', 'Gradasi tombol.'),
                        $color('heading', 'Warna judul', 'Judul dan teks menu samping.'),
                        $color('panel', 'Panel biru', 'Latar section Produk di beranda dan kartu telepon.'),
                        $color('footer', 'Footer', 'Latar bagian bawah.'),
                        $color('background', 'Latar halaman', 'Warna dasar website.'),
                        $color('text', 'Teks isi', 'Teks paragraf.'),
                    ]),
                Section::make('Font')->columnSpanFull()->columns(2)->schema([
                    Select::make('heading_font')->label('Font judul')->options(ThemeStyles::FONTS)->required(),
                    Select::make('body_font')->label('Font isi')->options(ThemeStyles::FONTS)->required(),
                ]),
                Section::make('Ukuran')->columnSpanFull()->columns(3)->schema([
                    $number('page_width', 'Lebar maksimum isi', 'Bawaan 1920.', 960, 1920),
                    $number('corner_radius', 'Kelengkungan sudut', '0 = kotak. Bawaan 8.', 0, 30),
                    $number('section_spacing', 'Jarak antar section', 'Bawaan 40.', 0, 120),
                ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $this->store($this->form->getState());

        Notification::make()->title('Tema tersimpan')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('Lihat website')->icon('heroicon-o-eye')->color('gray')
                ->url(url('/'))->openUrlInNewTab(),
            Action::make('reset')->label('Kembalikan ke bawaan')->color('gray')
                ->requiresConfirmation()
                ->modalDescription('Semua warna, font, dan ukuran kembali ke tampilan awal.')
                ->action(function () {
                    $this->store(ThemeStyles::DEFAULTS);
                    $this->form->fill(ThemeStyles::DEFAULTS);
                    Notification::make()->title('Tema dikembalikan ke bawaan')->success()->send();
                }),
        ];
    }

    private function store(array $values): void
    {
        $theme = Theme::query()->where('is_active', true)->first()
            ?? Theme::updateOrCreate(['name' => 'Default'], ['is_active' => true]);

        foreach (array_intersect_key($values, ThemeStyles::DEFAULTS) as $key => $value) {
            $group = str_ends_with($key, '_font') ? 'typography' : (is_numeric($value) ? 'layout' : 'colors');
            $theme->settings()->updateOrCreate(['key' => $key], ['group' => $group, 'value' => (string) $value]);
        }
    }
}
