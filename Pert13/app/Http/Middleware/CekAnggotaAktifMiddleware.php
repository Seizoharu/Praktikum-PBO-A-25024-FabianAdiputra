<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAnggotaAktifMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Anggota-Aktif') !== 'true') {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak: header X-Anggota-Aktif harus bernilai true.',
            ], 403);
        }

        return $next($request);
    }
}
