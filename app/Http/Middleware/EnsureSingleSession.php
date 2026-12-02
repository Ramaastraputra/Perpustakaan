<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Belum login: arahkan ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Sesi ini bukan sesi aktif terbaru: keluarkan
        if (Auth::user()->current_session_id !== $request->session()->getId()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Sesi Anda diakhiri karena akun ini login di peramban atau perangkat lain.');
        }

        return $next($request);
    }
}