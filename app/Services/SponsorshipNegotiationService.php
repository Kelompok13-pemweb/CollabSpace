<?php

namespace App\Services;

use App\Models\SponsorshipApproval;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Notifications\SponsorshipNegotiationUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class SponsorshipNegotiationService
{
    public function __construct(private AuditLogService $audit, private SponsorMagicLinkService $magicLinks) {}

    public function postMessage(SponsorshipRequest $request, string $sender, string $body, ?User $user = null, ?Request $httpRequest = null): void
    {
        $request->messages()->create(['user_id' => $user?->id, 'sender_type' => $sender, 'body' => $body]);
        $this->audit->record('sponsorship.message_sent', $request, [], ['sender_type' => $sender], $httpRequest);
        $this->notifyOpponent($request, $sender, 'Pesan baru dikirim untuk permintaan '.$request->code.'.');
    }

    public function submitCounterOffer(SponsorshipRequest $request, string $proposer, array $data, ?User $user = null, ?Request $httpRequest = null): SponsorshipOfferVersion
    {
        $offer = DB::transaction(function () use ($request, $proposer, $data, $user) {
            $locked = SponsorshipRequest::query()->lockForUpdate()->findOrFail($request->id);
            $this->ensureNegotiable($locked);
            $current = $locked->offerVersions()->orderByDesc('version')->firstOrFail();
            $offer = $locked->offerVersions()->create([
                'version' => $current->version + 1, 'proposed_by' => $user?->id, 'proposer_type' => $proposer,
                'amount' => $data['amount'] ?? $current->amount, 'terms' => $data['terms'] ?? $current->terms ?? [], 'note' => $data['note'],
            ]);
            $locked->messages()->create(['user_id' => $user?->id, 'sender_type' => $proposer, 'body' => 'Counter-offer versi '.$offer->version.': '.$data['note']]);
            $locked->update(['status' => SponsorshipRequest::STATUS_NEGOTIATING]);

            return $offer;
        });
        $this->audit->record('sponsorship.counter_offer_created', $offer, [], ['request_id' => $request->id, 'version' => $offer->version, 'amount' => $offer->amount], $httpRequest);
        $this->notifyOpponent($request, $proposer, 'Counter-offer versi '.$offer->version.' telah diajukan.');

        return $offer;
    }

    public function approveOffer(SponsorshipRequest $request, SponsorshipOfferVersion $offer, string $approver, string $name, ?string $email = null, ?User $user = null, ?Request $httpRequest = null): bool
    {
        abort_unless((int) $offer->sponsorship_request_id === (int) $request->id, 404);
        $this->ensureNegotiable($request);
        SponsorshipApproval::firstOrCreate(['offer_version_id' => $offer->id, 'approver_type' => $approver], ['user_id' => $user?->id, 'approver_name' => $name, 'approver_email' => $email, 'approved_at' => now()]);
        $agreed = $offer->approvals()->whereIn('approver_type', ['ormawa', 'sponsor'])->distinct('approver_type')->count('approver_type') === 2;
        if ($agreed) {
            $request->update(['status' => SponsorshipRequest::STATUS_AGREED]);
        }
        $this->audit->record('sponsorship.approved_by_'.$approver, $offer, [], ['request_id' => $request->id, 'offer_version' => $offer->version, 'agreed' => $agreed], $httpRequest);
        $this->notifyOpponent($request, $approver, $agreed ? 'Kedua pihak menyetujui versi '.$offer->version.'. Kemitraan disepakati.' : ucfirst($approver).' menyetujui versi '.$offer->version.'.');

        return $agreed;
    }

    public function rejectRequest(SponsorshipRequest $request, string $reason, ?User $user = null, ?Request $httpRequest = null): void
    {
        $oldStatus = $request->status;
        $this->ensureNegotiable($request);
        DB::transaction(function () use ($request, $reason, $user) {
            $request->update(['status' => SponsorshipRequest::STATUS_REJECTED]);
            $request->messages()->create(['user_id' => $user?->id, 'sender_type' => 'sponsor', 'body' => 'Undangan ditolak.'.($reason !== '' ? ' '.$reason : '')]);
        });
        $this->audit->record('sponsorship.rejected_by_sponsor', $request, ['status' => $oldStatus], ['status' => SponsorshipRequest::STATUS_REJECTED, 'reason' => $reason], $httpRequest);
        $this->notifyOpponent($request, 'sponsor', 'Undangan sponsorship '.$request->code.' ditolak.'.($reason !== '' ? ' Alasan: '.$reason : ''));
    }

    private function ensureNegotiable(SponsorshipRequest $request): void
    {
        if (! in_array($request->status, [SponsorshipRequest::STATUS_PENDING, SponsorshipRequest::STATUS_NEGOTIATING], true)) {
            throw ValidationException::withMessages(['status' => 'Permintaan ini tidak lagi dapat dinegosiasikan.']);
        }
    }

    private function notifyOpponent(SponsorshipRequest $request, string $sender, string $message): void
    {
        $request->loadMissing(['campaign', 'user']);
        $sponsorPortalUrl = $sender === 'ormawa' ? $this->magicLinks->urlFor($request) : null;
        $notification = new SponsorshipNegotiationUpdatedNotification($request, $sender, $message, $sponsorPortalUrl);
        if ($sender === 'ormawa') {
            $sponsor = $request->sponsorUser ?: User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower($request->sponsor_email)])->first();
            $sponsor ? $sponsor->notify($notification) : Notification::route('mail', $request->sponsor_email)->notify($notification);
        } else {
            $request->user?->notify($notification);
        }
    }
}
