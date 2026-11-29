<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Event;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = Campaign::query()
            ->where('user_id', Auth::id())
            ->with('event')
            ->withCount(['sponsorshipItems', 'benefits'])
            ->latest();

        if ($statusFilter && array_key_exists($statusFilter, Campaign::STATUSES)) {
            $query->where('status', $statusFilter);
        }

        $campaigns = $query->paginate(10)->withQueryString();

        return view('ormawa.campaigns.index', [
            'campaigns' => $campaigns,
            'statusFilter' => $statusFilter,
            'statuses' => Campaign::STATUSES,
        ]);
    }

    public function create(): View
    {
        $events = Event::query()
            ->where('user_id', Auth::id())
            ->orderBy('title')
            ->get();

        return view('ormawa.campaigns.create', compact('events'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCampaign($request, requireProposal: false);

        DB::transaction(function () use ($request, $validated) {
            $proposalData = $this->handleProposalUpload($request);

            $campaign = Campaign::create([
                'event_id' => $validated['event_id'],
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => Campaign::STATUS_DRAFT,
                ...$proposalData,
            ]);

            $this->syncItemsAndBenefits($campaign, $validated);
        });

        return redirect()
            ->route('ormawa.campaigns.index')
            ->with('success', 'Campaign berhasil dibuat sebagai Draft.');
    }

    public function show(Campaign $campaign): View
    {
        $this->authorizeOwner($campaign);

        $campaign->load(['event', 'sponsorshipItems', 'benefits']);

        return view('ormawa.campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign): View
    {
        $this->authorizeOwner($campaign);
        abort_unless($campaign->canBeEdited(), 403, 'Campaign yang sudah terbit atau diarsipkan tidak dapat diedit.');

        $events = Event::query()
            ->where('user_id', Auth::id())
            ->orderBy('title')
            ->get();

        $campaign->load(['sponsorshipItems', 'benefits']);

        return view('ormawa.campaigns.edit', compact('campaign', 'events'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->authorizeOwner($campaign);
        abort_unless($campaign->canBeEdited(), 403, 'Campaign yang sudah terbit atau diarsipkan tidak dapat diedit.');

        $validated = $this->validateCampaign($request, requireProposal: false);

        DB::transaction(function () use ($request, $validated, $campaign) {
            $proposalData = $this->handleProposalUpload($request, $campaign);

            $campaign->update([
                'event_id' => $validated['event_id'],
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'description' => $validated['description'] ?? null,
                ...$proposalData,
            ]);

            $this->syncItemsAndBenefits($campaign, $validated);
        });

        return redirect()
            ->route('ormawa.campaigns.index')
            ->with('success', 'Campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->authorizeOwner($campaign);
        abort_unless($campaign->isDraft(), 403, 'Hanya campaign berstatus Draft yang bisa dihapus.');

        if ($campaign->proposal_path && Storage::disk('local')->exists($campaign->proposal_path)) {
            Storage::disk('local')->delete($campaign->proposal_path);
        }

        $campaign->delete();

        return redirect()
            ->route('ormawa.campaigns.index')
            ->with('success', 'Draft campaign berhasil dihapus.');
    }

    public function submitReview(Campaign $campaign): RedirectResponse
    {
        $this->authorizeOwner($campaign);
        abort_unless($campaign->status === Campaign::STATUS_DRAFT, 422, 'Hanya Draft yang dapat diajukan ke Pending Review.');

        $campaign->update([
            'status' => Campaign::STATUS_PENDING_REVIEW,
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Campaign diajukan ke status Pending Review.');
    }

    public function publish(Campaign $campaign): RedirectResponse
    {
        $this->authorizeOwner($campaign);
        abort_unless(
            in_array($campaign->status, [Campaign::STATUS_DRAFT, Campaign::STATUS_PENDING_REVIEW], true),
            422,
            'Campaign tidak dapat dipublikasikan dari status saat ini.'
        );

        $campaign->update([
            'status' => Campaign::STATUS_PUBLISHED,
            'published_at' => $campaign->published_at ?? now(),
        ]);

        return back()->with('success', 'Campaign berhasil dipublikasikan.');
    }

    public function archive(Campaign $campaign): RedirectResponse
    {
        $this->authorizeOwner($campaign);
        abort_unless($campaign->status !== Campaign::STATUS_ARCHIVED, 422, 'Campaign sudah diarsipkan.');

        $campaign->update([
            'status' => Campaign::STATUS_ARCHIVED,
            'archived_at' => now(),
        ]);

        return back()->with('success', 'Campaign berhasil diarsipkan.');
    }

    public function proposal(Campaign $campaign, string $mode = 'view'): StreamedResponse
    {
        $this->authorizeProposalAccess($campaign);

        abort_if(
            empty($campaign->proposal_path) || !Storage::disk('local')->exists($campaign->proposal_path),
            404,
            'File proposal PDF tidak ditemukan.'
        );

        $downloadName = $campaign->proposal_original_name ?: 'proposal-' . $campaign->slug . '.pdf';

        if ($mode === 'download') {
            return Storage::disk('local')->download($campaign->proposal_path, $downloadName, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return Storage::disk('local')->response($campaign->proposal_path, $downloadName, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
        ]);
    }

    private function validateCampaign(Request $request, bool $requireProposal): array
    {
        return $request->validate([
            'event_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) {
                    $exists = Event::where('id', $value)->where('user_id', Auth::id())->exists();
                    if (!$exists) {
                        $fail('Event yang dipilih tidak valid atau bukan milik akun Anda.');
                    }
                },
            ],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:5000', function ($attribute, $value, $fail) {
                if (RichText::plainLength($value) > 1000) $fail('Ringkasan maksimal 1.000 karakter.');
            }],
            'description' => ['nullable', 'string', 'max:30000', function ($attribute, $value, $fail) {
                if (RichText::plainLength($value) > 10000) $fail('Deskripsi campaign maksimal 10.000 karakter.');
            }],
            'proposal' => [$requireProposal ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:5120'],
            'items' => ['nullable', 'array'],
            'items.*.type' => ['required_with:items', 'in:uang,barang,jasa'],
            'items.*.item_name' => ['required_with:items', 'string', 'max:255'],
            'items.*.target_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
            'benefits' => ['nullable', 'array'],
            'benefits.*.tier_or_category' => ['nullable', 'string', 'max:100'],
            'benefits.*.title' => ['required_with:benefits', 'string', 'max:255'],
            'benefits.*.description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function handleProposalUpload(Request $request, ?Campaign $existing = null): array
    {
        if (!$request->hasFile('proposal')) {
            return [];
        }

        if ($existing && $existing->proposal_path && Storage::disk('local')->exists($existing->proposal_path)) {
            Storage::disk('local')->delete($existing->proposal_path);
        }

        $file = $request->file('proposal');
        $path = $file->store('proposals/' . Auth::id(), 'local');

        return [
            'proposal_path' => $path,
            'proposal_original_name' => $file->getClientOriginalName(),
            'proposal_size' => $file->getSize(),
        ];
    }

    private function syncItemsAndBenefits(Campaign $campaign, array $validated): void
    {
        $campaign->sponsorshipItems()->delete();
        foreach ($validated['items'] ?? [] as $item) {
            if (empty($item['item_name'])) {
                continue;
            }
            $campaign->sponsorshipItems()->create([
                'type' => $item['type'],
                'item_name' => $item['item_name'],
                'target_amount' => $item['target_amount'] ?? null,
                'quantity' => $item['quantity'] ?? 1,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        $campaign->benefits()->delete();
        foreach ($validated['benefits'] ?? [] as $benefit) {
            if (empty($benefit['title'])) {
                continue;
            }
            $campaign->benefits()->create([
                'tier_or_category' => $benefit['tier_or_category'] ?? null,
                'title' => $benefit['title'],
                'description' => $benefit['description'] ?? null,
            ]);
        }
    }

    private function authorizeOwner(Campaign $campaign): void
    {
        abort_unless((int) $campaign->user_id === (int) Auth::id(), 403);
    }

    private function authorizeProposalAccess(Campaign $campaign): void
    {
        $user = Auth::user();
        $isOwner = $user && (int) $campaign->user_id === (int) $user->id;
        $isAdmin = $user && $user->hasRole('super_admin');
        $isPublished = $campaign->status === Campaign::STATUS_PUBLISHED;

        abort_unless($isOwner || $isAdmin || $isPublished, 403, 'Anda tidak memiliki akses ke proposal campaign ini.');
    }
}
