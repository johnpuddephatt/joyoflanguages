<?php

namespace App\Support;

class YouTube
{
    /**
     * Extract the video ID from any common YouTube URL format
     * (watch?v=, youtu.be/, embed/, shorts/, live/).
     */
    public static function id(string $url): ?string
    {
        $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5);

        if (preg_match('~youtu\.be/([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }

        if (preg_match('~youtube(?:-nocookie)?\.com/(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }

        if (preg_match('~youtube\.com/watch\?(?:.*?&)?v=([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Extract the start time in seconds from a `t` or `start` parameter
     * (query string or fragment). Accepts "95", "95s", "1m35s", "1h2m3s".
     */
    public static function start(string $url): ?int
    {
        $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5);

        if (! preg_match('~[?&#](?:t|start)=([0-9hms]+)~i', $url, $m)) {
            return null;
        }

        $value = strtolower($m[1]);

        if (ctype_digit($value)) {
            $seconds = (int) $value;
        } elseif (preg_match('/^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s)?$/', $value, $parts)) {
            $seconds = (int) ($parts[1] ?? 0) * 3600
                + (int) ($parts[2] ?? 0) * 60
                + (int) ($parts[3] ?? 0);
        } else {
            return null;
        }

        return $seconds > 0 ? $seconds : null;
    }

    /**
     * Build an embed URL, preserving any start time from the original link.
     */
    public static function embedUrl(string $url): ?string
    {
        $id = static::id($url);

        if (! $id) {
            return null;
        }

        $start = static::start($url);

        return "https://www.youtube.com/embed/{$id}".($start ? "?start={$start}" : '');
    }

    /**
     * Replace bare YouTube URLs in HTML (not those inside href attributes)
     * with embedded iframes.
     */
    public static function replaceUrlsWithEmbeds(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        return preg_replace_callback(
            '~(?<!href=")https?://(?:www\.)?(?:youtube\.com/watch\?|youtu\.be/)[^\s"\'<]+~i',
            function ($match) {
                $embed = static::embedUrl($match[0]);

                if (! $embed) {
                    return $match[0];
                }

                return "<iframe loading='lazy' class='w-full h-auto aspect-video' width='560' height='315' src='".e($embed)."' frameborder='0' allowfullscreen></iframe>";
            },
            $html
        );
    }
}
