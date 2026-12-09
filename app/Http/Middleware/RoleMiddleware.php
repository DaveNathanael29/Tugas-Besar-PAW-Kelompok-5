<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi peran pengguna (pemilik / staf) pada Apotek Rizqina Farma.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if (!$user || !$user->is_active || !in_array($user->role, $roles, true)) {
            $required = implode(', ', array_map('ucfirst', $roles));
            abort(403, "Akses ditolak. Halaman atau aksi ini hanya dapat diakses oleh peran: {$required}.");
        }

        return $next($request);
    }
}
