<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        // Choose guard based on role
        $guard = $role === 'SuperAdmin' ? 'superadmin' : ($role === 'Admin' ? 'admin' : 'teacher');

        // Check if user is logged in for this guard
        if (!Auth::guard($guard)->check()) {
            return redirect()->route('login');
        }

        // Check if user's role matches
        $user = Auth::guard($guard)->user();
        if ($user->role != $role) {
            return abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
