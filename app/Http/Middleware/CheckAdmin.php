<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Guests are sent to the login page
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Everyone except an admin gets a 403 response
        abort_unless(Gate::allows('manage-students'), 403, 'Only an admin can access this page.');

        return $next($request);
    }
}