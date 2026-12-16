<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUmpegAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('umpeg_admin')->check()) {
            return redirect()->route('umpeg.pemeliharaan.admin.login');
        }

        return $next($request);
    }
}
