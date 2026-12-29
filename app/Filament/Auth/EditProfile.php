<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Profil admin di dalam panel (dengan sidebar). Validasi, penyimpanan, dan 2FA
 * tetap dari Filament; di sini hanya susunan form. Blok 2FA muncul di bawah form.
 */
class EditProfile extends BaseEditProfile
{
    public static function getLabel(): string
    {
        return 'Profil Saya';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
            ->components([
                Section::make('Informasi Akun')
                    ->description('Nama dan email yang dipakai untuk masuk.')
                    ->columns(['md' => 2])
                    ->schema([
                        $this->getNameFormComponent()->label('Nama'),
                        $this->getEmailFormComponent()->label('Email'),
                    ]),
                Section::make('Kata Sandi')
                    ->description('Kosongkan jika tidak ingin mengganti. Mengganti email atau kata sandi memerlukan kata sandi saat ini.')
                    ->columns(['md' => 2])
                    ->schema([
                        $this->getPasswordFormComponent()->label('Kata sandi baru'),
                        $this->getPasswordConfirmationFormComponent()->label('Ulangi kata sandi baru'),
                        $this->getCurrentPasswordFormComponent()->label('Kata sandi saat ini'),
                    ]),
            ]);
    }
}
