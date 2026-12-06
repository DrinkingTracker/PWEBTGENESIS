<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    /**
     * Halaman hanya boleh dibuka oleh pengguna yang sudah login.
     * Parameter $guard berisi 'web' (donatur) atau 'admin'.
     * Contoh pemakaian di route: middleware('cek.login:admin')
     */
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        if (Auth::guard($guard)->check()) {
            // jadikan guard ini guard aktif, supaya $request->user() mengembalikan akun yang benar
            Auth::shouldUse($guard);

            return $next($request);
        }

        return redirect()->route('login');
    }
}
