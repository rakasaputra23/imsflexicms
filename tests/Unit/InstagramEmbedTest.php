<?php

namespace Tests\Unit;

use App\Sections\Instagram;
use PHPUnit\Framework\TestCase;

class InstagramEmbedTest extends TestCase
{
    public function test_accepts_profile_url_handle_and_bare_username(): void
    {
        foreach ([
            'https://www.instagram.com/pt_inka/',
            'https://instagram.com/pt_inka?igsh=abc',
            'http://m.instagram.com/pt_inka',
            'instagram.com/pt_inka',
            '@pt_inka',
            'pt_inka',
            '  pt_inka  ',
        ] as $input) {
            $this->assertSame('https://www.instagram.com/pt_inka/embed', Instagram::embedUrl($input), $input);
        }
    }

    public function test_profile_url_is_plain_profile_link(): void
    {
        $this->assertSame('https://www.instagram.com/pt_inka/', Instagram::profileUrl('@pt_inka'));
    }

    public function test_rejects_empty_foreign_hosts_posts_and_unsafe_input(): void
    {
        foreach ([
            null, '', '   ',
            'https://evil.example/pt_inka',
            'https://www.instagram.com/p/ABC123/',
            'https://www.instagram.com/explore/',
            'javascript:alert(1)',
            'pt inka',
            '"><script>x</script>',
            'https://www.instagram.com/pt_inka"onload="x',
            str_repeat('a', 31),
        ] as $input) {
            $this->assertNull(Instagram::embedUrl($input), (string) $input);
        }
    }
}
