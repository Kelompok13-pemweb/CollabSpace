<?php

namespace App\Services;

use App\Models\SponsorshipMagicLink;
use App\Models\SponsorshipRequest;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SponsorMagicLinkService
{
    public function urlFor(SponsorshipRequest $request, bool $renew = false): string
    {
        return DB::transaction(function () use ($request, $renew): string {
            $lockedRequest = SponsorshipRequest::query()->lockForUpdate()->findOrFail($request->id);
            $activeLink = $lockedRequest->magicLinks()
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->latest('id')
                ->first();

            if (! $renew && $activeLink?->token_encrypted) {
                try {
                    $token = Crypt::decryptString($activeLink->token_encrypted);

                    return route('sponsor.guest.portal', ['token' => $token]);
                } catch (DecryptException) {
                    // Rotate unreadable legacy/corrupt token records below.
                }
            }

            if (in_array($lockedRequest->status, [SponsorshipRequest::STATUS_PENDING, SponsorshipRequest::STATUS_NEGOTIATING], true)
                && $lockedRequest->response_due_at?->isPast()) {
                throw ValidationException::withMessages(['response_due_at' => 'Batas respons sponsorship telah berakhir.']);
            }

            $lockedRequest->magicLinks()->whereNull('revoked_at')->update(['revoked_at' => now()]);

            $token = Str::random(64);
            $expiresAt = now()->addDays(7);
            if (in_array($lockedRequest->status, [SponsorshipRequest::STATUS_PENDING, SponsorshipRequest::STATUS_NEGOTIATING], true)
                && $lockedRequest->response_due_at
                && $lockedRequest->response_due_at->lessThan($expiresAt)) {
                $expiresAt = $lockedRequest->response_due_at;
            }

            SponsorshipMagicLink::create([
                'sponsorship_request_id' => $lockedRequest->id,
                'token_hash' => hash('sha256', $token),
                'token_encrypted' => Crypt::encryptString($token),
                'expires_at' => $expiresAt,
            ]);

            return route('sponsor.guest.portal', ['token' => $token]);
        });
    }
}
