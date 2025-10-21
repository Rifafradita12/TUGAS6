<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // contoh sederhana tanpa database login
        // kamu bisa ganti logika sesuai sistem autentikasi kamu
        $isAdmin = $request->header('Role') === 'admin';

        if (! $isAdmin) {
            return response()->json(['message' => 'Akses ditolak, hanya admin yang bisa melakukan aksi ini.'], 403);
        }

        return $next($request);
    }
}
