<?php

namespace App\Http\Middleware;

use App\Models\SponsorshipMagicLink;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateSponsorMagicLink
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $request->route('token');
        abort_if(strlen($token) < 43, 404);
        $link = SponsorshipMagicLink::with('request')->where('token_hash', hash('sha256', $token))->first();
        abort_unless($link, 404);
        if ($link->revoked_at) {
            return response()->view('sponsor.guest.unavailable', ['reason' => 'Tautan ini telah dicabut. Minta pengirim mengirimkan akses terbaru.'], 410);
        }
        $isNegotiable = in_array($link->request->status, ['pending', 'negotiating'], true);
        if ($link->expires_at->isPast() || ($isNegotiable && $link->request->response_due_at?->isPast())) {
            if ($isNegotiable) {
                $link->request->update(['status' => 'expired']);
            }

            return response()->view('sponsor.guest.unavailable', ['reason' => 'Tautan ini sudah kedaluwarsa. Hubungi pengirim untuk mendapatkan akses baru.'], 410);
        }
        if ($request->user()) {
            $user = $request->user();
            $isSponsor = $user->roles()->where('name', 'sponsor')->where('guard_name', 'web')->exists();
            if ($isSponsor && mb_strtolower($user->email) === mb_strtolower($link->request->sponsor_email)) {
                $destination = in_array($link->request->status, ['agreed', 'ongoing', 'completed'], true)
                    ? 'sponsor.partnerships.show'
                    : 'sponsor.invitations.show';

                return redirect()->route($destination, $link->request);
            }
        }

        // A valid magic link is its own guest access; keep any unrelated app session intact.
        $link->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('sponsor_magic_link', $link);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
