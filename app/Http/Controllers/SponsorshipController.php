<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Report;
use App\Models\SponsorshipMagicLink;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Notifications\SponsorshipInvitationNotification;
use App\Rules\MaxPlainTextLength;
use App\Services\AuditLogService;
use App\Services\SponsorMagicLinkService;
use App\Services\SponsorshipNegotiationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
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

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->isVerifiedOrmawa()) {
            return redirect()->route('ormawa.verification')->with('error', 'Verifikasi organisasi harus disetujui sebelum membuat undangan sponsorship.');
        }
        $campaigns = Campaign::where('user_id', $request->user()->id)->where('status', Campaign::STATUS_PUBLISHED)->with(['event', 'sponsorshipItems', 'benefits'])->get();
        $recommended = Campaign::where('status', Campaign::STATUS_PUBLISHED)->where('user_id', '!=', $request->user()->id)
            ->with(['event', 'sponsorshipItems', 'benefits'])->latest('published_at')->limit(3)->get();

        return view('ormawa.sponsorship.create', compact('campaigns', 'recommended'));
    }

    public function store(Request $request)
    {
        if (! $request->user()->isVerifiedOrmawa()) {
            return redirect()->route('ormawa.verification')->with('error', 'Verifikasi organisasi harus disetujui sebelum membuat undangan sponsorship.');
        }
        $data = $request->validate([
            'campaign_id' => ['required', 'integer', 'exists:campaigns,id'], 'sponsor_name' => ['required', 'string', 'max:160'],
            'contact_name' => ['nullable', 'string', 'max:120'], 'sponsor_email' => ['required', 'email', 'max:255'],
            'response_due_at' => ['required', 'date', 'after:now'],
            'invitation_message' => ['nullable', 'string', 'max:10000', new MaxPlainTextLength(3000, 'Pesan undangan')],
        ]);
        $campaign = Campaign::with('event')->where('user_id', $request->user()->id)->where('status', Campaign::STATUS_PUBLISHED)->findOrFail($data['campaign_id']);
        $sponsorshipRequest = DB::transaction(function () use ($request, $data, $campaign) {
            $item = SponsorshipRequest::create($data + [
                'code' => 'CS-'.strtoupper(Str::random(6)), 'event_id' => $campaign->event_id,
                'user_id' => $request->user()->id, 'sponsor_user_id' => User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower($data['sponsor_email'])])->value('id'), 'status' => 'draft',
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

    public function sendMessage(Request $request, SponsorshipRequest $sponsorshipRequest, SponsorshipNegotiationService $negotiation): RedirectResponse
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true), 422, 'Percakapan hanya tersedia selama undangan menunggu respons atau negosiasi.');
        $data = $request->validate([
            'body' => ['required', 'string', 'max:10000', new MaxPlainTextLength(3000, 'Pesan')],
        ]);

        $negotiation->postMessage($sponsorshipRequest, 'ormawa', $data['body'], $request->user(), $request);

        return back()->with('status', 'Pesan berhasil dikirim ke sponsor.');
    }

    public function invite(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit, SponsorMagicLinkService $magicLinks)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless($sponsorshipRequest->status === 'draft', 422);
        $sponsorshipRequest->update(['status' => 'pending', 'invited_at' => now()]);
        $this->sendInvitation($sponsorshipRequest, $magicLinks->urlFor($sponsorshipRequest, renew: true));
        $audit->record('sponsorship_invited', $sponsorshipRequest, [], ['sponsor_email' => $sponsorshipRequest->sponsor_email]);

        return back()->with('status', 'Undangan dikirim ke '.$sponsorshipRequest->sponsor_email.'. Status respons: Pending.');
    }

    public function renewMagicLink(Request $request, SponsorshipRequest $sponsorshipRequest, SponsorMagicLinkService $magicLinks)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true), 422);
        abort_if($sponsorshipRequest->response_due_at?->isPast(), 422, 'Batas respons sudah berakhir.');
        $this->sendInvitation($sponsorshipRequest, $magicLinks->urlFor($sponsorshipRequest, renew: true));

        return back()->with('status', 'Tautan baru diterbitkan. Tautan sebelumnya telah dicabut.');
    }

    private function sendInvitation(SponsorshipRequest $sponsorshipRequest, string $url): void
    {
        $sponsorshipRequest->load(['campaign.event', 'user']);
        $registeredSponsor = User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower($sponsorshipRequest->sponsor_email)])->first();
        $expiresAt = $sponsorshipRequest->magicLinks()->whereNull('revoked_at')->latest('id')->value('expires_at');
        $notification = new SponsorshipInvitationNotification($sponsorshipRequest, $url, Carbon::parse($expiresAt));
        $registeredSponsor ? $registeredSponsor->notify($notification) : Notification::route('mail', $sponsorshipRequest->sponsor_email)->notify($notification);
    }

    public function portal(Request $request, string $token): View
    {
        /** @var SponsorshipMagicLink $link */
        $link = $request->attributes->get('sponsor_magic_link');
        $sponsorshipRequest = $link->request->load(['campaign.event', 'campaign.user', 'campaign.sponsorshipItems', 'campaign.benefits', 'offerVersions.approvals', 'messages', 'reports.uploader']);
        $currentOffer = $sponsorshipRequest->latestOffer;

        return view('sponsor.guest.portal', compact('sponsorshipRequest', 'currentOffer', 'token'));
    }

    public function guestProposal(Request $request, string $token): StreamedResponse
    {
        $link = $request->attributes->get('sponsor_magic_link');
        $campaign = $link->request->campaign;
        abort_if(! $campaign->proposal_path || ! Storage::disk('local')->exists($campaign->proposal_path), 404, 'Proposal tidak tersedia.');
        if ($request->boolean('download')) {
            return Storage::disk('local')->download($campaign->proposal_path, $campaign->proposal_original_name ?: 'proposal.pdf', [
                'Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return Storage::disk('local')->response($campaign->proposal_path, $campaign->proposal_original_name ?: 'proposal.pdf', [
            'Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="'.addslashes($campaign->proposal_original_name ?: 'proposal.pdf').'"',
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function guestReportPreview(Request $request, string $token, Report $report): StreamedResponse
    {
        $link = $request->attributes->get('sponsor_magic_link');
        $sponsorshipRequest = $link->request;
        abort_unless(in_array($sponsorshipRequest->status, [SponsorshipRequest::STATUS_ONGOING, SponsorshipRequest::STATUS_COMPLETED], true), 404);
        abort_unless((int) $report->sponsorship_request_id === (int) $sponsorshipRequest->id, 404);
        abort_unless(in_array($report->type, [Report::TYPE_LPJ, Report::TYPE_POP], true), 404);
        abort_unless(in_array($report->mime_type, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true), 415);
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);

        return Storage::disk($report->disk)->response($report->file_path, $report->original_name, [
            'Content-Type' => $report->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'; sandbox",
        ], 'inline');
    }

    public function guestReportDownload(Request $request, string $token, Report $report): StreamedResponse
    {
        $link = $request->attributes->get('sponsor_magic_link');
        $sponsorshipRequest = $link->request;
        abort_unless(in_array($sponsorshipRequest->status, [SponsorshipRequest::STATUS_ONGOING, SponsorshipRequest::STATUS_COMPLETED], true), 404);
        abort_unless((int) $report->sponsorship_request_id === (int) $sponsorshipRequest->id, 404);
        abort_unless(in_array($report->type, [Report::TYPE_LPJ, Report::TYPE_POP], true), 404);
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);

        return Storage::disk($report->disk)->download($report->file_path, $report->original_name, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function guestMessage(Request $request, string $token, SponsorshipNegotiationService $negotiation)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:10000', new MaxPlainTextLength(3000, 'Pesan')]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $negotiation->postMessage($link->request, 'sponsor', $data['body']);

        return back()->with('status', 'Pesan berhasil dikirim.');
    }

    public function guestOffer(Request $request, string $token, SponsorshipNegotiationService $negotiation)
    {
        $data = $request->validate(['amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999'], 'note' => ['required', 'string', 'max:8000', new MaxPlainTextLength(2000, 'Catatan')]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        abort_unless(in_array($sr->status, ['pending', 'negotiating'], true), 422);
        $negotiation->submitCounterOffer($sr, 'sponsor', $data);

        return back()->with('status', 'Counter-offer tersimpan sebagai versi baru. Riwayat sebelumnya tetap utuh.');
    }

    public function guestApprove(Request $request, string $token, SponsorshipNegotiationService $negotiation)
    {
        $data = $request->validate(['approver_name' => ['required', 'string', 'max:120'], 'approved' => ['accepted']]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        $offer = $sr->offerVersions()->latest('version')->firstOrFail();
        $negotiation->approveOffer($sr, $offer, 'sponsor', $data['approver_name'], $sr->sponsor_email);

        return back()->with('status', 'Persetujuan sponsor untuk versi '.$offer->version.' sudah tercatat.');
    }

    public function guestReject(Request $request, string $token, SponsorshipNegotiationService $negotiation)
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:4000', new MaxPlainTextLength(1000, 'Alasan')]]);
        $link = $request->attributes->get('sponsor_magic_link');
        $sr = $link->request;
        $negotiation->rejectRequest($sr, $data['reason'] ?? '');

        return back()->with('status', 'Keputusan menolak undangan telah dicatat.');
    }

    public function approveAsOrmawa(Request $request, SponsorshipRequest $sponsorshipRequest, SponsorshipOfferVersion $offer, SponsorshipNegotiationService $negotiation)
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless((int) $offer->sponsorship_request_id === (int) $sponsorshipRequest->id, 404);
        $negotiation->approveOffer($sponsorshipRequest, $offer, 'ormawa', $request->user()->name, $request->user()->email, $request->user(), $request);

        return back()->with('status', 'Persetujuan Ormawa untuk versi '.$offer->version.' sudah tercatat.');
    }

    public function markOngoing(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless($sponsorshipRequest->status === SponsorshipRequest::STATUS_AGREED, 422, 'Hanya kemitraan yang disepakati dapat dimulai.');
        $sponsorshipRequest->update(['status' => SponsorshipRequest::STATUS_ONGOING]);
        $audit->record('sponsorship.marked_ongoing', $sponsorshipRequest, ['status' => SponsorshipRequest::STATUS_AGREED], ['status' => SponsorshipRequest::STATUS_ONGOING], $request);

        return back()->with('status', 'Kemitraan ditandai sedang berjalan.');
    }

    public function markCompleted(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeOwner($request, $sponsorshipRequest);
        abort_unless($sponsorshipRequest->status === SponsorshipRequest::STATUS_ONGOING, 422, 'Hanya kemitraan berjalan yang dapat diselesaikan.');
        abort_unless($sponsorshipRequest->reports()->whereIn('type', [Report::TYPE_LPJ, Report::TYPE_POP])->exists(), 422, 'Unggah minimal satu dokumen LPJ atau PoP yang terhubung ke permintaan ini terlebih dahulu.');
        $sponsorshipRequest->update(['status' => SponsorshipRequest::STATUS_COMPLETED]);
        $audit->record('sponsorship.marked_completed', $sponsorshipRequest, ['status' => SponsorshipRequest::STATUS_ONGOING], ['status' => SponsorshipRequest::STATUS_COMPLETED], $request);

        return back()->with('status', 'Kemitraan selesai dan laporan sudah tercatat.');
    }

    private function authorizeOwner(Request $request, SponsorshipRequest $sponsorshipRequest): void
    {
        abort_unless((int) $sponsorshipRequest->user_id === (int) $request->user()->id, 403);
    }
}
