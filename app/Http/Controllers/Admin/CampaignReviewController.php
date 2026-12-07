<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
// use App\Models\User;
use App\Notifications\CampaignReviewNotification;
use App\Rules\MaxPlainTextLength;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class CampaignReviewController extends Controller
{
    //Tampilan daftar campaign yang menunggu review
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->with(['user:id,name,email', 'event:id,title', 'sponsorshipItems', 'benefits'])
            ->where('status', Campaign::STATUS_PENDING_REVIEW)
            ->orderBy('submitted_at')
            ->paginate(10);

        return view('admin.campaign-reviews.index', compact('campaigns'));
    }

    //Tampilan detail campaign yang menunggu review
    public function approve(Campaign $campaign, AuditLogService $auditLogs): RedirectResponse
    {
        $this->review($campaign, Campaign::STATUS_PUBLISHED, null, $auditLogs);

        return back()->with('success', 'Campaign disetujui dan diterbitkan. Ormawa sudah diberi notifikasi.');
    }

    //Tampilan detail campaign yang menunggu review
    public function requestRevision(Request $request, Campaign $campaign, AuditLogService $auditLogs): RedirectResponse
    {
        $notes = $this->validatedNotes($request);
        $this->review($campaign, Campaign::STATUS_REVISION_REQUESTED, $notes, $auditLogs);

        return back()->with('success', 'Permintaan revisi dikirim dan Ormawa sudah diberi notifikasi.');
    }

    //Tampilan detail campaign yang menunggu review
    public function reject(Request $request, Campaign $campaign, AuditLogService $auditLogs): RedirectResponse
    {
        $notes = $this->validatedNotes($request);
        $this->review($campaign, Campaign::STATUS_REJECTED, $notes, $auditLogs);

        return back()->with('success', 'Campaign ditolak dan Ormawa sudah diberi notifikasi.');
    }

    // Validasi catatan review
    private function validatedNotes(Request $request): string
    {
        return $request->validate([
            'review_notes' => ['required', 'string', 'max:4000', new MaxPlainTextLength(1000, 'Catatan review')],
        ], ['review_notes.required' => 'Catatan wajib diisi agar Ormawa tahu tindak lanjutnya.'])['review_notes'];
    }

    // Proses review campaign
    private function review(Campaign $campaign, string $status, ?string $notes, AuditLogService $auditLogs): void
    {
        $owner = $campaign->user;
        $reviewedCampaign = DB::transaction(function () use ($campaign, $status, $notes, $auditLogs) {
            $lockedCampaign = Campaign::query()->lockForUpdate()->findOrFail($campaign->id);
            abort_unless($lockedCampaign->status === Campaign::STATUS_PENDING_REVIEW, 422, 'Campaign ini sudah tidak berada dalam antrean review.');

            $lockedCampaign->update([
                'status' => $status,
                'review_notes' => $notes,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'published_at' => $status === Campaign::STATUS_PUBLISHED ? now() : null,
            ]);

            $auditLogs->record('campaign.reviewed', $lockedCampaign, ['status' => Campaign::STATUS_PENDING_REVIEW], [
                'status' => $status,
                'review_notes' => $notes,
            ]);

            return $lockedCampaign;
        });

        $event = match ($status) {
            Campaign::STATUS_PUBLISHED => 'approved',
            Campaign::STATUS_REVISION_REQUESTED => 'revision',
            default => 'rejected',
        };
        $owner->notify(new CampaignReviewNotification($reviewedCampaign, $event, $notes));
    }
}
