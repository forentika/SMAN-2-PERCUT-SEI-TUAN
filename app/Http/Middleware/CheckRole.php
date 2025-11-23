<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        logger("CheckRole middleware running for user role: " . $user->roles);

        if (!$user) {
            return redirect()->route('login');  
        }

        if (in_array($user->roles, $roles)) {
            return $next($request);
        }

        logger("Unauthorized access attempt by role: " . $user->roles);
        abort(403);
    }
}