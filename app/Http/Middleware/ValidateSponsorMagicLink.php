<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateSponsorMagicLink
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user(), 403, 'Portal sponsor ini hanya tersedia untuk akses guest.');

        $token = (string) $request->route('token');
        abort_if(strlen($token) < 43, 404);

        // Validasi hash, masa berlaku, dan pencabutan token dihubungkan dengan modul sponsorship.
        $request->attributes->set('sponsor_magic_link_token', $token);

        return $next($request);
    }
}
