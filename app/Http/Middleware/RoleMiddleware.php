<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();
        if (! $user || (! empty($roles) && ! in_array($user->level, $roles, true))) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
