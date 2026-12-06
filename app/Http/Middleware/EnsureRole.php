<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Aplikasi ini hanya melayani pemilik hewan; peran lain tidak berhak masuk.
        abort_unless($user->role === $role, 403);

        return $next($request);
    }
}
