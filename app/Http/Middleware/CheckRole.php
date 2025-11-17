<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('alumni.login')->with('error', 'Please login to continue.');
        }

        $user = Auth::user();

        // Check if user status is active
        if ($user->status !== 'active') {
            if ($user->status === 'pending') {
                Auth::logout();
                return redirect()->route('alumni.login')->with('error', 'Your account is pending approval.');
            }
            Auth::logout();
            return redirect()->route('alumni.login')->with('error', 'Your account is inactive or deactivated.');
        }

        // Check if user has the required role
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
