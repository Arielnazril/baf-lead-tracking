<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BlockStaffFromPublicPortal
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return redirect()
                ->route('dashboard.index')
                ->with('error', 'Akses ditolak: Anda sedang login sebagai petugas internal. Silakan keluar (Logout) terlebih dahulu jika ingin mengakses portal publik nasabah.');
        }

        $response = $next($request);

        if (method_exists($response, 'headers')) {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        return $response;
    }
}
