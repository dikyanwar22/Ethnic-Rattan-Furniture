<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Jika pengguna sudah terautentikasi
            return $next($request);
        }

        // Jika pengguna belum terautentikasi, redirect ke halaman login
        return redirect('/login');
    }
}
