<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsUsable
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->account_status === 'suspended', 403, 'Akun ini sedang ditangguhkan.');

        return $next($request);
    }
}
