<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->password_reset_required) {
            // Allow the password change route
            if ($request->is('password/change') || $request->is('password/change/*')) {
                return $next($request);
            }

            // Allow logout
            if ($request->is('logout') || $request->is('logout/*')) {
                return $next($request);
            }

            // Redirect to password change page
            return redirect()->route('password.change');
        }

        return $next($request);
    }
}
