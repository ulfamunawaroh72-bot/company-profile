<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah role user yang sedang login termasuk dalam daftar role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Pastikan user sudah login, dan cek apakah kolom role miliknya ada di dalam daftar $roles
        if (! $request->user() || ! in_array($request->user()->role, $roles)) {
            abort(403, 'AKSES DITOLAK: Jabatan akun Anda tidak memiliki izin untuk mengakses modul 
ini.');
        }

        // 2. Jika diizinkan, lanjutkan perjalanan request menuju Controller
        return $next($request);
    }
}
