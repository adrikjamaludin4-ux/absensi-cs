<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return redirect()
                ->route('login')
                ->with('error', 'Sesi Anda telah berakhir atau Anda belum login. Silakan masuk terlebih dahulu.');
        }

        if ($request->user()->role !== $role) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Akses ditolak! Akun Anda tidak memiliki izin untuk membuka halaman tersebut. Silakan login menggunakan akun dengan peran yang sesuai.');
        }

        return $next($request);
    }
}
