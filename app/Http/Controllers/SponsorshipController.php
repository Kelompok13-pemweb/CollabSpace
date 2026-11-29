<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\SponsorshipApproval;
use App\Models\SponsorshipMagicLink;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Notifications\SponsorshipInvitationNotification;
use App\Services\AuditLogService;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SponsorshipController extends Controller
{
    public function index(Request $request): View
    {
        $requests = SponsorshipRequest::where('user_id', $request->user()->id)->with(['event', 'campaign', 'offerVersions.approvals'])->latest()->paginate(12);
        return view('ormawa.sponsorship.index', compact('requests'));
    }

    public function create(Request $request): View
    {
        $campaigns = Campaign::where('user_id', $request->user()->id)->where('status', Campaign::STATUS_PUBLISHED)->with(['event', 'sponsorshipItems', 'benefits'])->get();
        $recommended = Campaign::where('status', Campaign::STATUS_PUBLISHED)->where('user_id', '!=', $request->user()->id)
            ->with(['event', 'sponsorshipItems', 'benefits'])->latest('published_at')->limit(3)->get();
        return view('ormawa.sponsorship.create', compact('campaigns', 'recommended'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campaign_id' => ['required', 'integer', 'exists:campaigns,id'], 'sponsor_name' => ['required', 'string', 'max:160'],
            'contact_name' => ['nullable', 'string', 'max:120'], 'sponsor_email' => ['required', 'email', 'max:255'],
            'response_due_at' => ['required', 'date', 'after:now'],
            'invitation_message' => ['nullable', 'string', 'max:10000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 3000) $fail('Pesan undangan maksimal 3.000 karakter.'); }],
        ]);
        $campaign = Campaign::with('event')->where('user_id', $request->user()->id)->where('status', Campaign::STATUS_PUBLISHED)->findOrFail($data['campaign_id']);
        $sponsorshipRequest = DB::transaction(function () use ($request, $data, $campaign) {
            $item = SponsorshipRequest::create($data + [
                'code' => 'CS-'.strtoupper(Str::random(6)), 'event_id' => $campaign->event_id,
                'user_id' => $request->user()->id, 'status' => 'draft',
            ]);
            $items = $campaign->sponsorshipItems->map(fn ($row) => ['type' => $row->type, 'item_name' => $row->item_name, 'quantity' => $row->quantity, 'target_amount' => $row->target_amount, 'notes' => $row->notes])->all();
            $benefits = $campaign->benefits->map(fn ($row) => ['title' => $row->title, 'description' => $row->description, 'tier' => $row->tier_or_category])->all();
            $amount = $campaign->sponsorshipItems->firstWhere('type', 'uang')?->target_amount;
            $item->offerVersions()->create(['version' => 1, 'proposed_by' => $request->user()->id, 'proposer_type' => 'ormawa', 'amount' => $amount, 'terms' => ['items' => $items, 'benefits' => $benefits], 'note' => 'Penawaran awal']);
            return $item;
        });
        return redirect()->route('ormawa.sponsorship-requests.show', $sponsorshipRequest)->with('status', 'Draft sponsorship berhasil dibuat. Tinjau lalu kirim undangan.');
    }

    public function show(Request $request, SponsorshipRequest $sponsorshipRequest): View
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        $sponsorshipRequest->load(['event', 'campaign', 'offerVersions.approvals', 'messages.user', 'magicLinks']);
        return view('ormawa.sponsorship.show', compact('sponsorshipRequest'));
    }

    public function invite(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless($sponsorshipRequest->status === 'draft', 422);
        $sponsorshipRequest->update(['status' => 'pending', 'invited_at' => now()]);
        $this->issueLink($sponsorshipRequest);
        $registeredSponsor = User::where('email', $sponsorshipRequest->sponsor_email)->first();
        $registeredSponsor?->notify(new SponsorshipInvitationNotification($sponsorshipRequest->load(['campaign', 'user'])));
        $audit->record('sponsorship_invited', $sponsorshipRequest, [], ['sponsor_email' => $sponsorshipRequest->sponsor_email]);
        return back()->with('status', 'Undangan dikirim ke '.$sponsorshipRequest->sponsor_email.'. Status respons: Pending.');
    }

    public function renewMagicLink(Request $request, SponsorshipRequest $sponsorshipRequest)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true), 422);
        abort_if($sponsorshipRequest->response_due_at?->isPast(), 422, 'Batas respons sudah berakhir.');
        $this->issueLink($sponsorshipRequest);
        return back()->with('status', 'Tautan baru diterbitkan. Tautan sebelumnya telah dicabut.');
    }

    private function issueLink(SponsorshipRequest $sponsorshipRequest): void
    {
        $sponsorshipRequest->magicLinks()->whereNull('revoked_at')->update(['revoked_at' => now()]);
        $token = Str::random(64);
        $link = SponsorshipMagicLink::create(['sponsorship_request_id' => $sponsorshipRequest->id, 'token_hash' => hash('sha256', $token), 'expires_at' => min($sponsorshipRequest->response_due_at, now()->addDays(7))]);
        $url = route('sponsor.guest.portal', ['token' => $token]);
        $intro = RichText::plainText($sponsorshipRequest->invitation_message) ?: 'Kami mengundang Anda untuk meninjau penawaran kerja sama ini.';
        $body = "Halo {$sponsorshipRequest->contact_name},\n\n{$intro}\n\n{$sponsorshipRequest->user->name} mengundang {$sponsorshipRequest->sponsor_name} untuk campaign {$sponsorshipRequest->campaign->title}.\n\nBuka portal privat: {$url}\nTautan berlaku sampai {$link->expires_at->timezone(config('app.timezone'))->format('d M Y H:i')} dan hanya untuk request {$sponsorshipRequest->code}.";
        Mail::raw($body, fn ($message) => $message->to($sponsorshipRequest->sponsor_email, $sponsorshipRequest->contact_name)->subject('Undangan sponsorship · '.$sponsorshipRequest->campaign->title));
    }

    public function portal(Request $request, string $token): View
    {
        /** @var SponsorshipMagicLink $link */
        $link = $request->attributes->get('sponsor_magic_link');
        $sponsorshipRequest = $link->request->load(['campaign.event', 'campaign.user', 'campaign.sponsorshipItems', 'campaign.benefits', 'offerVersions.approvals', 'messages']);
        $currentOffer = $sponsorshipRequest->offerVersions->sortByDesc('version')->first();
        return view('sponsor.guest.portal', compact('sponsorshipRequest', 'currentOffer', 'token'));
    }

    public function guestProposal(Request $request, string $token): StreamedResponse
    {
        $link = $request->attributes->get('sponsor_magic_link');
        $campaign = $link->request->campaign;
        abort_if(!$campaign->proposal_path || !Storage::disk('local')->exists($campaign->proposal_path), 404, 'Proposal tidak tersedia.');
        return Storage::disk('local')->response($campaign->proposal_path, $campaign->proposal_original_name ?: 'proposal.pdf', [
            'Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="'.addslashes($campaign->proposal_original_name ?: 'proposal.pdf').'"',
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function guestMessage(Request $request, string $token)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:10000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 3000) $fail('Pesan maksimal 3.000 karakter.'); }]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $link->request->messages()->create(['sender_type' => 'sponsor', 'body' => $data['body']]);
        return back()->with('status', 'Pesan berhasil dikirim.');
    }

    public function guestOffer(Request $request, string $token)
    {
        $data = $request->validate(['amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999'], 'note' => ['required', 'string', 'max:8000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 2000) $fail('Catatan maksimal 2.000 karakter.'); }]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        abort_unless(in_array($sr->status, ['pending', 'negotiating'], true), 422);
        DB::transaction(function () use ($sr, $data) {
            $current = $sr->offerVersions()->latest('version')->firstOrFail();
            $terms = $current->terms ?? [];
            $new = $sr->offerVersions()->create(['version' => $current->version + 1, 'proposer_type' => 'sponsor', 'amount' => $data['amount'] ?? $current->amount, 'terms' => $terms, 'note' => $data['note']]);
            $sr->messages()->create(['sender_type' => 'sponsor', 'body' => 'Counter-offer v'.$new->version.': '.$data['note']]);
            $sr->update(['status' => 'negotiating']);
        });
        return back()->with('status', 'Counter-offer tersimpan sebagai versi baru. Riwayat sebelumnya tetap utuh.');
    }

    public function guestApprove(Request $request, string $token)
    {
        $data = $request->validate(['approver_name' => ['required', 'string', 'max:120'], 'approved' => ['accepted']]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        $offer = $sr->offerVersions()->latest('version')->firstOrFail();
        if ($offer->approvals()->where('approver_type', 'sponsor')->exists()) {
            return back()->with('status', 'Persetujuan sponsor untuk versi '.$offer->version.' sudah tercatat.');
        }
        abort_unless(in_array($sr->status, ['pending', 'negotiating'], true), 422);
        SponsorshipApproval::firstOrCreate(['offer_version_id' => $offer->id, 'approver_type' => 'sponsor'], ['approver_name' => $data['approver_name'], 'approver_email' => $sr->sponsor_email, 'approved_at' => now()]);
        $this->markAgreedIfComplete($sr, $offer);
        return back()->with('status', 'Persetujuan sponsor untuk versi '.$offer->version.' telah dicatat.');
    }

    public function guestReject(Request $request, string $token)
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:4000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 1000) $fail('Alasan maksimal 1.000 karakter.'); }]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        abort_unless(in_array($sr->status, ['pending', 'negotiating'], true), 422);
        $sr->update(['status' => 'rejected']);
        $sr->messages()->create(['sender_type' => 'sponsor', 'body' => 'Undangan ditolak.'.(!empty($data['reason']) ? ' '.$data['reason'] : '')]);
        return back()->with('status', 'Keputusan menolak undangan telah dicatat.');
    }

    public function approveAsOrmawa(Request $request, SponsorshipRequest $sponsorshipRequest, SponsorshipOfferVersion $offer)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless((int) $offer->sponsorship_request_id === (int) $sponsorshipRequest->id, 404);
        if ($offer->approvals()->where('approver_type', 'ormawa')->exists()) {
            return back()->with('status', 'Persetujuan Ormawa untuk versi '.$offer->version.' sudah tercatat.');
        }
        abort_unless(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true), 422);
        SponsorshipApproval::firstOrCreate(['offer_version_id' => $offer->id, 'approver_type' => 'ormawa'], ['user_id' => $request->user()->id, 'approver_name' => $request->user()->name, 'approver_email' => $request->user()->email, 'approved_at' => now()]);
        $this->markAgreedIfComplete($sponsorshipRequest, $offer);
        return back()->with('status', 'Persetujuan Ormawa untuk versi '.$offer->version.' telah dicatat.');
    }

    private function markAgreedIfComplete(SponsorshipRequest $request, SponsorshipOfferVersion $offer): void
    {
        if ($offer->approvals()->whereIn('approver_type', ['ormawa', 'sponsor'])->distinct('approver_type')->count('approver_type') === 2) $request->update(['status' => 'agreed']);
    }

    private function authorizeOwner(Request $request, SponsorshipRequest $sponsorshipRequest): void
    {
        abort_unless((int) $sponsorshipRequest->user_id === (int) $request->user()->id, 403);
    }
}
