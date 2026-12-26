<?php

namespace App\Sections;

/**
 * Mengubah isian admin (URL profil, @username, atau username saja) menjadi URL embed resmi Instagram.
 * Host selalu dikunci ke www.instagram.com, jadi isian admin tidak bisa dipakai untuk memuat situs lain.
 */
class Instagram
{
    /** Path Instagram yang bukan nama akun. */
    private const RESERVED = [
        'p', 'reel', 'reels', 'tv', 'explore', 'stories', 'accounts', 'direct',
        'about', 'legal', 'developer', 'web', 'oauth', 'challenge',
    ];

    public static function username(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }

        if (preg_match('~^(?:https?://)?(?:www\.|m\.)?instagram\.com/([^/?#]+)~i', $input, $m)) {
            $name = $m[1];
        } elseif (preg_match('~^@?([A-Za-z0-9._]{1,30})$~', $input, $m)) {
            $name = $m[1];
        } else {
            return null;
        }

        if (! preg_match('~^[A-Za-z0-9._]{1,30}$~', $name) || in_array(strtolower($name), self::RESERVED, true)) {
            return null;
        }

        return $name;
    }

    /** URL iframe profil, mis. https://www.instagram.com/pt_inka/embed */
    public static function embedUrl(?string $input): ?string
    {
        $name = self::username($input);

        return $name ? 'https://www.instagram.com/'.$name.'/embed' : null;
    }

    /** Tautan biasa ke profil (untuk cadangan jika embed diblokir). */
    public static function profileUrl(?string $input): ?string
    {
        $name = self::username($input);

        return $name ? 'https://www.instagram.com/'.$name.'/' : null;
    }
}
