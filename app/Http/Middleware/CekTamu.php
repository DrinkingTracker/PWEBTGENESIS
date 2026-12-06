<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekTamu
{
    /**
     * Halaman hanya boleh dibuka oleh tamu (belum login), misalnya halaman login dan daftar.
     * Pengguna yang sudah login diarahkan ke halaman utamanya masing-masing.
     * Contoh pemakaian di route: middleware('cek.tamu:web,admin')
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        if (in_array('admin', $guards) && Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (in_array('web', $guards) && Auth::guard('web')->check()) {
            return redirect()->route('profil');
        }

        return $next($request);
    }
}
