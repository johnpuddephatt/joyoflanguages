<?php

namespace App\Http\Middleware;

use App\Support\AdminCookie;
use Closure;
use Illuminate\Http\Request;

/**
 * Runs on authenticated Nova requests. See AdminCookie.
 */
class RememberAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($user = $request->user()) {
            AdminCookie::queue($user);
        }

        return $next($request);
    }
}
