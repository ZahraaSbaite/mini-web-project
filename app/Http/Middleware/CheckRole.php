<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role) // [cite: 69]
    {
        // 1. Check if the user is not logged in [cite: 80, 81]
        if (!Auth::check()) {
            return redirect()->route('login'); // [cite: 83]
        }

        // 2. Check if the logged-in user's role is not the required role [cite: 87, 88]
        if (Auth::user()->role !== $role) {
            abort(403, "You are not authorized to access this page."); // [cite: 90]
        }

        // 3. If authorized, proceed to the next layer [cite: 97, 98]
        return $next($request);
    }
}
