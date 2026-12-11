<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeUser
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Guests are sent to the login page
        if (! $user) {
            return redirect()->route('login');
        }

        // Without a list of roles, any user with an active role may enter
        $allowed = $roles === []
            ? $user->role !== null
            : $user->hasRole(...$roles);

        abort_unless($allowed, 403, 'You are not allowed to access this page.');

        return $next($request);
    }
}