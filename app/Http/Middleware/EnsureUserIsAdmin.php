<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Allow access only to authenticated admin users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || ! Auth::user()->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'Unauthorized.');
            }

            Auth::logout();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Administrator access is required.']);
        }

        return $next($request);
    }
}
