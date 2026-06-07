<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles  // Bisa menerima banyak role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Cek apakah role user ada dalam daftar role yang diizinkan
        // in_array() = fungsi PHP untuk cek nilai ada dalam array
        if (!in_array(auth()->user()->role, $roles)) {
            // abort(403) = tampilkan halaman forbidden
            abort(403, 'Anda tidak memiliki akses ke halaman ini!');
            
            // Alternatif: redirect dengan pesan error
            // return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
        }

        // Kalau lolos pengecekan, lanjutkan request
        return $next($request);
    }
}