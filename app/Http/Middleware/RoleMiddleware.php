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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            abort(403, 'Akses ke Halaman ini hanya bisa diakses oleh ' . $role);
        }

        $user = auth()->user();
        $roleAktif = session('active_role') ?? $user->roles->first()?->nama_role;

        if ($roleAktif !== $role) {
            if ($user->hasRole($role)) {
                session(['active_role' => $role]);
            } else {
                abort(403, 'Akses ke Halaman ini hanya bisa diakses oleh ' . $role);
            }
        }

        return $next($request);
    }
}
