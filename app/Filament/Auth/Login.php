<?php

namespace App\Filament\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Halaman login admin. Logika autentikasi (validasi, pembatasan 5 percobaan/menit,
 * verifikasi 2 langkah) tetap dari Filament; di sini hanya teks dan tampilan yang dikustom.
 * Gaya visual ada di public/css/corporate-theme-admin.css.
 */
class Login extends BaseLogin
{
    public function getHeading(): string|Htmlable|null
    {
        return 'Masuk Admin';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'PT INKA Multi Solusi — Flexi CMS';
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->label('Email');
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()->label('Kata sandi');
    }

    protected function getRememberFormComponent(): Component
    {
        return parent::getRememberFormComponent()->label('Ingat saya');
    }

    protected function getAuthenticateFormAction(): Action
    {
        return parent::getAuthenticateFormAction()->label('Masuk');
    }
}
