<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return response()->view('errors.forbidden');
        }
        if (Auth::user()->role !== $role) {
            return response()->view('errors.forbidden');
        }
        return $next($request);
    }
}
