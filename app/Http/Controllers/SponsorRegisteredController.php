<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\SponsorshipApproval;
use App\Models\SponsorshipOfferVersion;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SponsorRegisteredController extends Controller
{
    private const INVITATION_STATUSES = ['pending', 'negotiating', 'rejected', 'expired'];
    private const PARTNERSHIP_STATUSES = ['agreed', 'ongoing', 'completed'];

    public function invitations(Request $request): View
    {
        $tab = $request->query('tab', 'active');
        abort_unless(in_array($tab, ['active', 'history'], true), 404);

        $statuses = $tab === 'history' ? ['rejected', 'expired'] : ['pending', 'negotiating'];
        $invitations = $this->sponsorRequests($request->user())
            ->whereIn('status', $statuses)
            ->with(['event:id,title,event_date,location', 'campaign:id,title,summary,proposal_path', 'offerVersions.approvals'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('sponsor.registered.invitations.index', compact('invitations', 'tab'));
    }

    public function showInvitation(Request $request, SponsorshipRequest $sponsorshipRequest): View
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, self::INVITATION_STATUSES, true), 404);

        $sponsorshipRequest->load([
            'event', 'campaign.sponsorshipItems', 'campaign.benefits', 'campaign.user',
            'offerVersions.approvals', 'messages.user',
        ]);
        $currentOffer = $sponsorshipRequest->offerVersions->sortByDesc('version')->first();

        return view('sponsor.registered.invitations.show', compact('sponsorshipRequest', 'currentOffer'));
    }

    public function sendMessage(Request $request, SponsorshipRequest $sponsorshipRequest): RedirectResponse
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        $this->ensureNegotiable($sponsorshipRequest);
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);

        $sponsorshipRequest->messages()->create([
            'user_id' => $request->user()->id,
            'sender_type' => 'sponsor',
            'body' => $data['body'],
        ]);

        return back()->with('status', 'Pesan negosiasi berhasil dikirim.');
    }

    public function counterOffer(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        $this->ensureNegotiable($sponsorshipRequest);
        $data = $request->validate([
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $offer = DB::transaction(function () use ($sponsorshipRequest, $request, $data) {
            $lockedRequest = SponsorshipRequest::query()->lockForUpdate()->findOrFail($sponsorshipRequest->id);
            $this->ensureNegotiable($lockedRequest);
            $current = $lockedRequest->offerVersions()->orderByDesc('version')->firstOrFail();

            $offer = $lockedRequest->offerVersions()->create([
                'version' => $current->version + 1,
                'proposed_by' => $request->user()->id,
                'proposer_type' => 'sponsor',
                'amount' => $data['amount'] ?? $current->amount,
                'terms' => $current->terms ?? [],
                'note' => $data['note'],
            ]);

            $lockedRequest->messages()->create([
                'user_id' => $request->user()->id,
                'sender_type' => 'sponsor',
                'body' => 'Counter-offer versi '.$offer->version.': '.$data['note'],
            ]);
            $lockedRequest->update(['status' => 'negotiating']);

            return $offer;
        });

        $audit->record('sponsorship.counter_offer_created', $offer, [], [
            'request_id' => $sponsorshipRequest->id,
            'version' => $offer->version,
            'amount' => $offer->amount,
        ], $request);

        return redirect()->route('sponsor.invitations.show', $sponsorshipRequest)->with('status', 'Counter-offer tersimpan sebagai versi baru. Riwayat terms sebelumnya tetap utuh.');
    }

    public function approve(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        $this->ensureNegotiable($sponsorshipRequest);
        $data = $request->validate(['approver_name' => ['required', 'string', 'max:120'], 'approved' => ['accepted']]);
        $offer = $sponsorshipRequest->offerVersions()->orderByDesc('version')->firstOrFail();

        SponsorshipApproval::firstOrCreate([
            'offer_version_id' => $offer->id,
            'approver_type' => 'sponsor',
        ], [
            'user_id' => $request->user()->id,
            'approver_name' => $data['approver_name'],
            'approver_email' => $request->user()->email,
            'approved_at' => now(),
        ]);

        $audit->record('sponsorship.approved_by_sponsor', $offer, [], [
            'request_id' => $sponsorshipRequest->id,
            'offer_version' => $offer->version,
        ], $request);

        $this->markAgreedIfBothApproved($sponsorshipRequest, $offer);

        return back()->with('status', 'Persetujuan sponsor untuk versi '.$offer->version.' berhasil dicatat.');
    }

    public function reject(Request $request, SponsorshipRequest $sponsorshipRequest, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        $this->ensureNegotiable($sponsorshipRequest);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);
        $oldStatus = $sponsorshipRequest->status;

        DB::transaction(function () use ($sponsorshipRequest, $request, $data) {
            $sponsorshipRequest->update(['status' => 'rejected']);
            $sponsorshipRequest->messages()->create([
                'user_id' => $request->user()->id,
                'sender_type' => 'sponsor',
                'body' => 'Undangan ditolak.'.(!empty($data['reason']) ? ' '.$data['reason'] : ''),
            ]);
        });

        $audit->record('sponsorship.rejected_by_sponsor', $sponsorshipRequest, ['status' => $oldStatus], [
            'status' => 'rejected',
            'reason' => $data['reason'] ?? null,
        ], $request);

        return redirect()->route('sponsor.invitations.index', ['tab' => 'history'])->with('status', 'Keputusan menolak undangan berhasil dicatat.');
    }

    public function proposal(Request $request, SponsorshipRequest $sponsorshipRequest, string $mode): StreamedResponse
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, [...self::INVITATION_STATUSES, ...self::PARTNERSHIP_STATUSES], true), 404);

        return $this->serveProposal($sponsorshipRequest, $mode);
    }

    public function partnerships(Request $request): View
    {
        $partnerships = $this->sponsorRequests($request->user())
            ->whereIn('status', self::PARTNERSHIP_STATUSES)
            ->with(['event:id,title,event_date,location', 'campaign:id,title,summary', 'offerVersions.approvals'])
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('sponsor.registered.partnerships.index', compact('partnerships'));
    }

    public function showPartnership(Request $request, SponsorshipRequest $sponsorshipRequest): View
    {
        $this->authorizeSponsor($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, self::PARTNERSHIP_STATUSES, true), 404);

        $sponsorshipRequest->load([
            'event', 'campaign.sponsorshipItems', 'campaign.benefits', 'campaign.user',
            'offerVersions.approvals', 'messages.user', 'reports.uploader',
        ]);
        $finalOffer = $sponsorshipRequest->offerVersions
            ->filter(fn (SponsorshipOfferVersion $offer) => $offer->approvals->contains('approver_type', 'ormawa') && $offer->approvals->contains('approver_type', 'sponsor'))
            ->sortByDesc('version')
            ->first();

        return view('sponsor.registered.partnerships.show', compact('sponsorshipRequest', 'finalOffer'));
    }

    public function reports(Request $request): View
    {
        $eligibleRequests = $this->sponsorRequests($request->user())->whereIn('status', ['ongoing', 'completed']);
        $eligibleRequestIds = (clone $eligibleRequests)->select('id');

        $reports = Report::query()
            ->with(['campaign:id,title,event_id', 'campaign.event:id,title', 'uploader:id,name', 'sponsorshipRequest:id,code,sponsor_email,status'])
            ->whereIn('sponsorship_request_id', $eligibleRequestIds)
            ->when($request->filled('request_id'), fn (Builder $query) => $query->where('sponsorship_request_id', $request->integer('request_id')))
            ->when($request->filled('event_id'), fn (Builder $query) => $query->whereHas('campaign.event', fn (Builder $event) => $event->whereKey($request->integer('event_id'))))
            ->when($request->filled('type'), fn (Builder $query) => $query->where('type', $request->string('type')->toString()))
            ->when($request->filled('category'), fn (Builder $query) => $query->where('category', $request->string('category')->toString()))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $requests = (clone $eligibleRequests)->with('event:id,title')->orderByDesc('updated_at')->get(['id', 'code', 'campaign_id', 'event_id', 'status']);
        $events = $requests->pluck('event')->unique('id')->sortBy('title')->values();
        $categories = Report::query()->whereIn('sponsorship_request_id', (clone $eligibleRequests)->select('id'))
            ->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('sponsor.registered.reports.index', compact('reports', 'requests', 'events', 'categories'));
    }

    public function previewReport(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        $this->authorizeReport($request, $report);
        abort_unless(in_array($report->mime_type, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true), 415, 'Pratinjau tersedia untuk PDF dan gambar.');
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);

        $audit->record('report.previewed_by_sponsor', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->response($report->file_path, $report->original_name, [
            'Content-Type' => $report->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'; sandbox",
        ], 'inline');
    }

    public function downloadReport(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        $this->authorizeReport($request, $report);
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);
        $audit->record('report.downloaded_by_sponsor', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->download($report->file_path, $report->original_name, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public static function sponsorRequests(User $user): Builder
    {
        return SponsorshipRequest::query()->whereRaw('LOWER(sponsor_email) = ?', [mb_strtolower($user->email)]);
    }

    private function authorizeSponsor(Request $request, SponsorshipRequest $sponsorshipRequest): void
    {
        abort_unless(mb_strtolower($sponsorshipRequest->sponsor_email) === mb_strtolower($request->user()->email), 403);
    }

    private function authorizeReport(Request $request, Report $report): void
    {
        abort_unless($report->sponsorship_request_id, 403);
        $sponsorshipRequest = SponsorshipRequest::findOrFail($report->sponsorship_request_id);
        $this->authorizeSponsor($request, $sponsorshipRequest);
        abort_unless(in_array($sponsorshipRequest->status, ['ongoing', 'completed'], true), 403);
    }

    private function ensureNegotiable(SponsorshipRequest $sponsorshipRequest): void
    {
        if (!in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true)) {
            throw ValidationException::withMessages(['request' => 'Undangan ini sudah tidak dapat diubah.']);
        }
    }

    private function markAgreedIfBothApproved(SponsorshipRequest $sponsorshipRequest, SponsorshipOfferVersion $offer): void
    {
        $approvalTypes = $offer->approvals()->pluck('approver_type')->unique();
        if ($approvalTypes->contains('ormawa') && $approvalTypes->contains('sponsor')) {
            $sponsorshipRequest->update(['status' => 'agreed']);
        }
    }

    private function serveProposal(SponsorshipRequest $sponsorshipRequest, string $mode): StreamedResponse
    {
        $campaign = $sponsorshipRequest->campaign;
        abort_if(!$campaign?->proposal_path || !Storage::disk('local')->exists($campaign->proposal_path), 404, 'Proposal tidak tersedia.');
        $name = $campaign->proposal_original_name ?: 'proposal-'.$campaign->slug.'.pdf';

        if ($mode === 'download') {
            return Storage::disk('local')->download($campaign->proposal_path, $name, [
                'Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
            ]);
        }

        return Storage::disk('local')->response($campaign->proposal_path, $name, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'; sandbox",
        ]);
    }
}
