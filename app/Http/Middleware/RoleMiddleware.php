<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // pengecekan login
        if(!auth()->check()) {
            return redirect()->route('login')->with('error', 'masuk terlebih dahulu');
        }

        // penegcekan role
        if(!in_array(auth()->user()->role_id, $roles)) {
            abort(403, 'anda tidak memiliki akses');
        }
        return $next($request);
    }
}
