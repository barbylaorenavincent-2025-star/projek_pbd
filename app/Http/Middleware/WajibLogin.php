<?php

// Penjaga buat sebelum halaman dibuka, pastikan kalau pengunjung belum login, arahkan ke halaman login. Kalau sudah login, silakan masuk.
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('iduser')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
