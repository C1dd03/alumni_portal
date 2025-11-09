<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('alumni.login')->with('error', 'Please login to access this page.');
        }

        $user = Auth::user();

        // Check if user is approved
        if (!$user->is_approved) {
            Auth::logout();
            return redirect()->route('alumni.login')->with('error', 'Your account is not approved.');
        }

        // Check if user has required role
        if (!in_array($user->role, $roles)) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
