<?php

namespace Tests\Unit;

use App\Support\YouTube;
use PHPUnit\Framework\TestCase;

class YouTubeTest extends TestCase
{
    /**
     * @dataProvider urls
     */
    public function test_embed_url(string $url, ?string $expected): void
    {
        $this->assertSame($expected, YouTube::embedUrl($url));
    }

    public static function urls(): array
    {
        $base = 'https://www.youtube.com/embed/dQw4w9WgXcQ';

        return [
            'watch, no time' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', $base],
            'watch, t seconds' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=95s', "$base?start=95"],
            'watch, encoded amp' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&amp;t=95', "$base?start=95"],
            'watch, v not first' => ['https://www.youtube.com/watch?feature=share&v=dQw4w9WgXcQ&t=1m35s', "$base?start=95"],
            'short link, t' => ['https://youtu.be/dQw4w9WgXcQ?t=95', "$base?start=95"],
            'short link, si + t' => ['https://youtu.be/dQw4w9WgXcQ?si=abc123&t=3723', "$base?start=3723"],
            'h/m/s' => ['https://youtu.be/dQw4w9WgXcQ?t=1h2m3s', "$base?start=3723"],
            'embed, start' => ['https://www.youtube.com/embed/dQw4w9WgXcQ?start=42', "$base?start=42"],
            'fragment' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ#t=42', "$base?start=42"],
            'shorts' => ['https://www.youtube.com/shorts/dQw4w9WgXcQ', $base],
            'zero time' => ['https://youtu.be/dQw4w9WgXcQ?t=0', $base],
            'not youtube' => ['https://vimeo.com/123456', null],
        ];
    }

    public function test_replaces_bare_urls_in_html_but_not_links(): void
    {
        $html = '<p>https://youtu.be/dQw4w9WgXcQ?t=95</p>'
            .'<p><a href="https://youtu.be/dQw4w9WgXcQ?t=10">link</a></p>';

        $result = YouTube::replaceUrlsWithEmbeds($html);

        $this->assertStringContainsString("src='https://www.youtube.com/embed/dQw4w9WgXcQ?start=95'", $result);
        $this->assertStringNotContainsString('?t=95', $result);
        $this->assertStringContainsString('<a href="https://youtu.be/dQw4w9WgXcQ?t=10">', $result);
    }

    public function test_handles_null_content(): void
    {
        $this->assertNull(YouTube::replaceUrlsWithEmbeds(null));
    }
}
