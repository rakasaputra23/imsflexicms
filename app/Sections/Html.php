<?php

namespace App\Sections;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Helper keamanan untuk output section. Semua data dari database diperlakukan tidak tepercaya.
 */
class Html
{
    /** Hanya izinkan http(s), mailto, tel, path relatif, dan anchor. */
    public static function url(?string $url): string
    {
        $url = trim((string) $url);

        if ($url !== '' && preg_match('~^(https?://|mailto:|tel:|/|#)~i', $url)) {
            return $url;
        }

        return '#';
    }

    /** Sanitasi konten rich text (FR: sanitasi konten rich text). */
    public static function clean(?string $html): string
    {
        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer');

        return (new HtmlSanitizer($config))->sanitize((string) $html);
    }

    /** URL publik untuk path file di disk public. Menerima string atau array (ambil yang pertama). */
    public static function media(string|array|null $value): ?string
    {
        if (is_array($value)) {
            $value = reset($value) ?: null;
        }

        if (! is_string($value) || $value === '' || str_contains($value, '..')) {
            return null;
        }

        return asset('storage/'.ltrim($value, '/'));
    }
}
