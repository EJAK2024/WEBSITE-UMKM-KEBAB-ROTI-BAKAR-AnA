<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->jabatan->contains('nama_jabatan', 'Owner')) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Hanya Owner yang dapat mengakses halaman ini.');
    }
}
