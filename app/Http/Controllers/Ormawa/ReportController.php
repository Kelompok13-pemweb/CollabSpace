<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Notifications\ReportAvailableNotification;
use App\Rules\MaxPlainTextLength;
use App\Services\AuditLogService;
use App\Services\SponsorMagicLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', 'all');
        abort_unless(in_array($period, ['all', 'weekly', 'monthly', 'yearly'], true), 404);
        $reports = Report::query()
            ->with(['campaign:id,title', 'uploader:id,name', 'sponsorshipRequest:id,code'])
            ->whereHas('campaign', fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($period !== 'all', fn ($query) => $query->where('created_at', '>=', match ($period) {
                'weekly' => now()->subDays(6)->startOfDay(),
                'monthly' => now()->subDays(29)->startOfDay(),
                'yearly' => now()->subMonthsNoOverflow(11)->startOfMonth(),
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $campaigns = Campaign::query()->where('user_id', $request->user()->id)->orderBy('title')->get(['id', 'title']);

        return view('ormawa.reports.index', compact('reports', 'campaigns', 'period'));
    }

    public function create(Request $request): View
    {
        $campaigns = Campaign::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('title')
            ->get(['id', 'title']);

        $sponsorshipRequests = SponsorshipRequest::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['ongoing', 'completed'])
            ->with('campaign:id,title')
            ->orderByDesc('updated_at')
            ->get(['id', 'code', 'campaign_id', 'status']);

        abort_if($campaigns->isEmpty(), 422, 'Buat campaign terlebih dahulu sebelum mengunggah laporan.');

        return view('ormawa.reports.create', compact('campaigns', 'sponsorshipRequests'));
    }

    public function store(Request $request, AuditLogService $audit, SponsorMagicLinkService $magicLinks): RedirectResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer', Rule::exists('campaigns', 'id')->where('user_id', $request->user()->id)],
            'sponsorship_request_id' => [
                'nullable', 'integer',
                Rule::exists('sponsorship_requests', 'id')
                    ->where('user_id', $request->user()->id)
                    ->where('campaign_id', $request->input('campaign_id'))
                    ->whereIn('status', ['ongoing', 'completed']),
            ],
            'type' => ['required', Rule::in([Report::TYPE_LPJ, Report::TYPE_POP])],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:15000', new MaxPlainTextLength(5000, 'Deskripsi laporan')],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'campaign_id.exists' => 'Campaign tidak ditemukan atau bukan milik akun kamu.',
            'file.mimes' => 'File harus berupa PDF, JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $campaign = Campaign::findOrFail($validated['campaign_id']);
        $file = $request->file('file');
        $path = $file->store('reports/'.$campaign->id, 'local');

        try {
            $report = Report::create([
                'campaign_id' => $campaign->id,
                'user_id' => $request->user()->id,
                'sponsorship_request_id' => $validated['sponsorship_request_id'] ?? null,
                'type' => $validated['type'],
                'category' => $validated['category'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'disk' => 'local',
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'file_size' => $file->getSize(),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        $audit->record('report.uploaded', $report, [], [
            'campaign_id' => $campaign->id,
            'type' => $report->type,
            'title' => $report->title,
            'file_path' => $report->file_path,
        ], $request);

        $admins = Role::query()->where('name', 'super_admin')->where('guard_name', 'web')->exists()
            ? User::role('super_admin')->get()
            : collect();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new ReportAvailableNotification($report->load(['campaign', 'uploader'])));
        }

        if ($report->sponsorship_request_id) {
            $sponsorshipRequest = SponsorshipRequest::with('sponsorUser')->find($report->sponsorship_request_id);
            if ($sponsorshipRequest) {
                $notification = new ReportAvailableNotification(
                    $report->load(['campaign', 'uploader']),
                    $magicLinks->urlFor($sponsorshipRequest),
                );
                $sponsorshipRequest->sponsorUser
                    ? $sponsorshipRequest->sponsorUser->notify($notification)
                    : Notification::route('mail', $sponsorshipRequest->sponsor_email)->notify($notification);
            }
        }

        return redirect()->route('ormawa.reports.index')->with('success', 'Dokumen laporan berhasil diunggah.');
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorizeReport($request, $report);
        $report->load(['campaign:id,title', 'uploader:id,name']);

        return view('ormawa.reports.show', compact('report'));
    }

    public function preview(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        $this->authorizeReport($request, $report);
        abort_unless($report->isPdf(), 415, 'Pratinjau hanya tersedia untuk dokumen PDF.');
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);

        $audit->record('report.previewed', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->response($report->file_path, $report->original_name, [
            'Content-Type' => $report->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'; sandbox",
        ], 'inline');
    }

    public function download(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        $this->authorizeReport($request, $report);
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);

        $audit->record('report.downloaded', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->download($report->file_path, $report->original_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        $this->authorizeReport($request, $report);
        $snapshot = $report->only(['id', 'campaign_id', 'type', 'title', 'file_path']);

        Storage::disk($report->disk)->delete($report->file_path);
        $report->delete();
        $audit->record('report.deleted', null, $snapshot, [], $request);

        return redirect()->route('ormawa.reports.index')->with('success', 'Dokumen laporan berhasil dihapus.');
    }

    private function authorizeReport(Request $request, Report $report): void
    {
        abort_unless($report->campaign()->where('user_id', $request->user()->id)->exists(), 403);
    }
}
