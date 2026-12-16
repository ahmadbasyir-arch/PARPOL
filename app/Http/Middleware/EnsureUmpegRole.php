<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUmpegRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('umpeg.peminjaman.login'));
        }

        abort_unless(in_array($user->role, $roles, true), 403);

        return $next($request);
    }
}
