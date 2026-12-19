<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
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
}
