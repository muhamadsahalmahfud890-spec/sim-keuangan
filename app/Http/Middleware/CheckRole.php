<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string[]  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return redirect('login');
        }

        // Admin always has access to everything
        if ($request->user()->role === 'admin') {
            return $next($request);
        }

        // Expand pipe separated roles
        $allRoles = [];
        foreach ($roles as $role) {
            $allRoles = array_merge($allRoles, explode('|', $role));
        }

        foreach ($allRoles as $role) {
            if ($request->user()->role === $role) {
                return $next($request);
            }
        }

        return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki izin untuk mengakses halaman tersebut.');
    }
}
