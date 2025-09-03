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
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== $role) {
            // Redirect based on actual user role
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki permission untuk mengakses halaman tersebut.');
            } else {
                return redirect()->route('pelamar.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki permission untuk mengakses halaman tersebut.');
            }
        }

        return $next($request);
    }
}