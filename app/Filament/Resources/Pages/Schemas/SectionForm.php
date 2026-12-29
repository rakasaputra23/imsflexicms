<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\SectionType;
use App\Sections\FieldFactory;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;

/** Form section versi halaman penuh: konten di kiri, pengaturan di kanan. */
class SectionForm
{
    /** Penjelasan untuk jenis section yang deskripsi bawaannya hanya mengulang nama. */
    private const GUIDE = [
        'cta_band' => 'Blok ajakan berisi judul, penjelasan, dan tombol. Kosongkan URL tombol untuk menyembunyikan tombol.',
        'social_feed' => 'Menampilkan profil Instagram. Isi judul dan link profil.',
        'hero_slider' => 'Slide besar di bagian atas halaman. Tambah satu item untuk setiap slide.',
        'info_split' => 'Teks dan poin di satu sisi, gambar di sisi lain.',
        'contact_info' => 'Judul, pengantar, dan kotak informasi kontak.',
        'contact_cta' => 'Kartu berisi pertanyaan dan tombol menuju halaman atau layanan lain.',
        'world_map' => 'Peta dunia dengan daftar negara tujuan. Tambah satu item untuk setiap negara.',
        'contact_map' => 'Peta Google Maps dari alamat atau nama tempat, dengan tulisan besar.',
        'visitor_stats' => 'Kotak angka statistik pengunjung.',
    ];

    public static function describe(SectionType $type): string
    {
        return self::GUIDE[$type->slug] ?? ($type->description ?: 'Belum ada deskripsi.');
    }

    public static function components(SectionType $type): array
    {
        return [
            Grid::make(['default' => 1, 'lg' => 3])->schema([
                Section::make('Konten')
                    ->description('Isi yang tampil di website. Kolom bertanda * wajib diisi. Kolom "(English)" boleh dikosongkan; versi Indonesia akan dipakai.')
                    ->columnSpan(['lg' => 2])
                    ->schema(FieldFactory::components($type->schema ?? [])),

                Group::make([
                    Section::make('Pengaturan section')->schema([
                        TextInput::make('name')
                            ->label('Nama layer (internal)')
                            ->helperText('Hanya terlihat di admin, untuk membedakan section.')
                            ->required()
                            ->maxLength(255),
                        Toggle::make('is_visible')
                            ->label('Tampilkan di website')
                            ->helperText('Matikan untuk menyembunyikan tanpa menghapus.')
                            ->default(true),
                    ]),
                    Section::make('Tampilan')
                        ->description('Opsional. Biarkan kosong untuk memakai tampilan bawaan.')
                        ->schema([
                            ColorPicker::make('settings.background')
                                ->label('Warna latar')
                                ->helperText('Format hex, contoh #ffffff.')
                                ->regex('/^#[0-9a-fA-F]{3,8}$/'),
                            Select::make('settings.alignment')->label('Perataan teks')
                                ->options(['left' => 'Kiri', 'center' => 'Tengah', 'right' => 'Kanan']),
                            Select::make('settings.padding')->label('Jarak atas dan bawah')
                                ->options(['none' => 'Tanpa', 'small' => 'Kecil', 'medium' => 'Sedang', 'large' => 'Besar'])
                                ->default('medium'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]),
        ];
    }
}
