<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SponsorshipMagicLink;

class ValidateSponsorMagicLink
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user(), 403, 'Portal sponsor ini hanya tersedia untuk akses guest.');

        $token = (string) $request->route('token');
        abort_if(strlen($token) < 43, 404);
        $link = SponsorshipMagicLink::with('request')->where('token_hash', hash('sha256', $token))->first();
        abort_unless($link, 404);
        if ($link->revoked_at) return response()->view('sponsor.guest.unavailable', ['reason' => 'Tautan ini telah dicabut. Minta pengirim mengirimkan akses terbaru.'], 410);
        if ($link->expires_at->isPast() || $link->request->response_due_at?->isPast()) {
            if (in_array($link->request->status, ['pending', 'negotiating'], true)) $link->request->update(['status' => 'expired']);
            return response()->view('sponsor.guest.unavailable', ['reason' => 'Tautan ini sudah kedaluwarsa. Hubungi pengirim untuk mendapatkan akses baru.'], 410);
        }
        $link->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('sponsor_magic_link', $link);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        return $response;
    }
}
