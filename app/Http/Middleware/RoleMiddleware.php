<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Kolom role yang benar: idrole
        if (!in_array(Auth::user()->idrole, $roles)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
