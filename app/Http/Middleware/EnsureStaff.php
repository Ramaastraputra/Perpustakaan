<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || Auth::user()->activeRole() !== 'pustakawan') {
            abort(403, 'Halaman ini khusus pustakawan.');
        }

        return $next($request);
    }
}