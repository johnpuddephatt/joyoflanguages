<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Lets the language subdomains recognise people who are logged in to Nova.
 *
 * Nova lives on the bare domain and its session cookie isn't sent to the
 * subdomains, so auth() is always empty there. Widening SESSION_DOMAIN would
 * share the session and XSRF cookies with every other app on a subdomain, so
 * this uses its own encrypted cookie instead. It only identifies admins for
 * previewing pages: don't use it to authorise anything sensitive.
 */
class AdminCookie
{
    public const NAME = 'jol_admin';

    private const MINUTES = 60 * 24 * 30;

    public static function queue(User $user): void
    {
        Cookie::queue(self::NAME, (string) $user->id, self::MINUTES, '/', self::domain());
    }

    public static function forget(): void
    {
        Cookie::queue(Cookie::forget(self::NAME, '/', self::domain()));
    }

    public static function isAdmin(Request $request): bool
    {
        $id = $request->cookie(self::NAME);

        return $id && User::whereKey($id)->where('enable_login', true)->exists();
    }

    private static function domain(): string
    {
        return parse_url(config('app.url'), PHP_URL_HOST);
    }
}
