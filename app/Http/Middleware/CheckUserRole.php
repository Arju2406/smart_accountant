<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Not logged in
        if (!auth()->check()) {
            return redirect()->route('manager.login');
        }

        $userType = auth()->user()->user_type;

        // Not in allowed roles
        if (!in_array($userType, $roles)) {
            return redirect()->route('manager.login')
                ->with('error', 'You are not authorized to access that page.');
        }

        return $next($request);
    }
}