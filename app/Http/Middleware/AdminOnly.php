<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pembatas role: hanya pengguna ber-role "admin" yang boleh lewat.
 * Dipakai pada grup route /admin/* (lihat routes/web.php) dengan alias "admin".
 */
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $pengguna = $request->user();

        if (! $pengguna || ! $pengguna->adalahAdmin()) {
            abort(403, 'Halaman ini hanya untuk admin.');
        }

        return $next($request);
    }
}
