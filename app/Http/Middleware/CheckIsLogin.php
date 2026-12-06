<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Latihan praktikum: hanya pengguna yang sudah login yang boleh lewat.
 * (Laravel sudah punya middleware bawaan `auth` dengan fungsi serupa;
 *  pada satu route pakai salah satunya saja, jangan keduanya.)
 */
class CheckIsLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->withErrors('Silahkan login terlebih dahulu!');
        }

        return $next($request);
    }
}
