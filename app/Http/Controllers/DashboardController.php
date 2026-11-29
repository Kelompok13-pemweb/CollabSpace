<?php

namespace App\Http\Controllers;

use App\Exports\DashboardSnapshotExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\User;
use App\Models\OrganizationVerification;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    private function dashboard(string $role, string $view): View
    {
        $user = request()->user();
        $logs = AuditLog::query()->with('user:id,name')->where('created_at', '>=', now()->subDays(6)->startOfDay());
        if ($role !== 'super_admin') {
            $logs->where('user_id', $user->id);
        }
        $dailyActivity = (clone $logs)->selectRaw('date(created_at) as day, count(*) as total')->groupBy('day')->pluck('total', 'day');
        $recentActivity = (clone $logs)->latest()->limit(6)->get();
        $chartSeries = collect(range(6, 0))->map(fn ($daysAgo) => (int) ($dailyActivity[now()->subDays($daysAgo)->toDateString()] ?? 0))->all();

        $stats = match ($role) {
            'super_admin' => [
                ['key' => 'stat_users_active', 'label' => 'Pengguna aktif', 'value' => User::where('account_status', User::ACCOUNT_ACTIVE)->count(), 'trend' => 'Akun dengan akses aktif'],
                ['key' => 'stat_verification_pending', 'label' => 'Menunggu verifikasi', 'value' => OrganizationVerification::whereIn('status', ['submitted', 'pending', 'revision_requested'])->count(), 'trend' => 'Perlu ditinjau admin'],
                ['key' => 'stat_campaigns_published', 'label' => 'Campaign aktif', 'value' => Campaign::where('status', Campaign::STATUS_PUBLISHED)->count(), 'trend' => 'Campaign terbit'],
                ['key' => 'stat_partnerships_active', 'label' => 'Kemitraan berjalan', 'value' => SponsorshipRequest::whereIn('status', ['agreed', 'ongoing'])->count(), 'trend' => 'Disepakati atau berlangsung'],
            ],
            'ormawa' => [
                ['key' => 'stat_campaigns', 'label' => 'Campaign', 'value' => Campaign::where('user_id', $user->id)->count(), 'trend' => 'Semua status campaign'],
                ['key' => 'stat_invitations_pending', 'label' => 'Proposal masuk', 'value' => SponsorshipRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'negotiating'])->count(), 'trend' => 'Menunggu respons sponsor'],
                ['key' => 'stat_partnerships_active', 'label' => 'Kemitraan aktif', 'value' => SponsorshipRequest::where('user_id', $user->id)->whereIn('status', ['agreed', 'ongoing'])->count(), 'trend' => 'Disepakati atau berlangsung'],
                ['key' => 'stat_support_value', 'label' => 'Nilai dukungan', 'value' => 'Rp'.number_format((int) SponsorshipRequest::where('user_id', $user->id)->whereIn('status', ['agreed', 'ongoing', 'completed'])->with('offerVersions')->get()->sum(fn ($item) => $item->offerVersions->sortByDesc('version')->first()?->amount ?? 0), 0, ',', '.'), 'trend' => 'Nilai terms kemitraan disepakati'],
            ],
            default => [],
        };

        return view($view, [
            'roleLabel' => match ($role) {
                'super_admin' => 'Super Admin', 'ormawa' => 'Ormawa', default => 'Sponsor'
            },
            'stats' => $stats,
            'chartSeries' => $chartSeries,
            'recentActivity' => $recentActivity,
            'accountStatus' => $user->account_status,
            'emailVerified' => (bool) $user->email_verified_at,
            'activityLabels' => collect(range(6, 0))->map(fn ($daysAgo) => now()->subDays($daysAgo)->locale('id')->isoFormat('dd'))->all(),
            'dataSummary' => $this->dataSummary($role, $user),
        ]);
    }

    public function admin(): View
    {
        return $this->dashboard('super_admin', 'admin.dashboard');
    }

    public function ormawa(): View
    {
        return $this->dashboard('ormawa', 'ormawa.dashboard');
    }

    public function sponsor(): View
    {
        $requests = SponsorRegisteredController::sponsorRequests(request()->user());
        $pendingCount = (clone $requests)->whereIn('status', ['pending', 'negotiating'])->count();
        $partnershipCount = (clone $requests)->whereIn('status', ['agreed', 'ongoing'])->count();
        $completedCount = (clone $requests)->where('status', 'completed')->count();
        $reportCount = Report::query()->whereIn('sponsorship_request_id', (clone $requests)->whereIn('status', ['ongoing', 'completed'])->select('id'))->count();
        $latestInvitations = (clone $requests)->whereIn('status', ['pending', 'negotiating'])->with(['campaign:id,title', 'event:id,title'])->latest()->limit(5)->get();
        $latestPartnerships = (clone $requests)->whereIn('status', ['agreed', 'ongoing', 'completed'])->with(['campaign:id,title', 'event:id,title'])->latest('updated_at')->limit(5)->get();

        return view('sponsor.dashboard', [
            'roleLabel' => 'Sponsor',
            'stats' => [
                ['key' => 'stat_sponsor_invitations', 'label' => 'Undangan perlu ditinjau', 'value' => $pendingCount, 'trend' => 'Menunggu dan negosiasi'],
                ['key' => 'stat_partnerships_active', 'label' => 'Kemitraan aktif', 'value' => $partnershipCount, 'trend' => 'Disepakati dan berlangsung'],
                ['key' => 'stat_partnerships_complete', 'label' => 'Kemitraan selesai', 'value' => $completedCount, 'trend' => 'Berstatus selesai'],
                ['key' => 'stat_reports', 'label' => 'Dokumen laporan', 'value' => $reportCount, 'trend' => 'LPJ dan bukti promosi'],
            ],
            'chartSeries' => $this->activityFor(request()->user()),
            'recentActivity' => AuditLog::with('user:id,name')->where('user_id', request()->user()->id)->latest()->limit(6)->get(),
            'accountStatus' => request()->user()->account_status,
            'emailVerified' => (bool) request()->user()->email_verified_at,
            'activityLabels' => collect(range(6, 0))->map(fn ($daysAgo) => now()->subDays($daysAgo)->locale('id')->isoFormat('dd'))->all(),
            'dataSummary' => $this->dataSummary('sponsor', request()->user()),
            'latestInvitations' => $latestInvitations,
            'latestPartnerships' => $latestPartnerships,
        ]);
    }

    private function activityFor(User $user): array
    {
        $counts = AuditLog::where('user_id', $user->id)->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('date(created_at) as day, count(*) as total')->groupBy('day')->pluck('total', 'day');
        return collect(range(6, 0))->map(fn ($daysAgo) => (int) ($counts[now()->subDays($daysAgo)->toDateString()] ?? 0))->all();
    }

    private function dataSummary(string $role, User $user): array
    {
        if ($role === 'super_admin') {
            return [
                ['key' => 'data_verifications', 'label' => 'Verifikasi organisasi menunggu', 'value' => OrganizationVerification::whereIn('status', ['submitted', 'pending', 'revision_requested'])->count(), 'url' => route('admin.verifications')],
                ['key' => 'data_suspended_accounts', 'label' => 'Akun ditangguhkan', 'value' => User::where('account_status', User::ACCOUNT_SUSPENDED)->count(), 'url' => route('admin.audit-logs.index')],
                ['key' => 'data_published_campaigns', 'label' => 'Campaign terbit', 'value' => Campaign::where('status', Campaign::STATUS_PUBLISHED)->count(), 'url' => route('campaigns.public.index')],
                ['key' => 'data_active_partnerships', 'label' => 'Kemitraan aktif', 'value' => SponsorshipRequest::whereIn('status', ['agreed', 'ongoing'])->count(), 'url' => route('admin.audit-logs.index')],
            ];
        }

        if ($role === 'ormawa') {
            return [
                ['key' => 'data_events', 'label' => 'Event terdaftar', 'value' => Event::where('user_id', $user->id)->count(), 'url' => route('ormawa.events.index')],
                ['key' => 'data_draft_campaigns', 'label' => 'Campaign draft', 'value' => Campaign::where('user_id', $user->id)->where('status', Campaign::STATUS_DRAFT)->count(), 'url' => route('ormawa.campaigns.index')],
                ['key' => 'data_review_campaigns', 'label' => 'Campaign menunggu tinjauan', 'value' => Campaign::where('user_id', $user->id)->where('status', Campaign::STATUS_PENDING_REVIEW)->count(), 'url' => route('ormawa.campaigns.index')],
                ['key' => 'data_sponsorship_requests', 'label' => 'Pengajuan sponsorship', 'value' => SponsorshipRequest::where('user_id', $user->id)->count(), 'url' => route('ormawa.sponsorship-requests.index')],
            ];
        }

        $requests = SponsorRegisteredController::sponsorRequests($user);
        return [
            ['key' => 'data_invitations_pending', 'label' => 'Undangan menunggu respons', 'value' => (clone $requests)->whereIn('status', ['pending', 'negotiating'])->count(), 'url' => route('sponsor.invitations.index')],
            ['key' => 'data_partnerships_active', 'label' => 'Kemitraan aktif', 'value' => (clone $requests)->whereIn('status', ['agreed', 'ongoing'])->count(), 'url' => route('sponsor.partnerships.index')],
            ['key' => 'data_partnerships_complete', 'label' => 'Kemitraan selesai', 'value' => (clone $requests)->where('status', 'completed')->count(), 'url' => route('sponsor.partnerships.index')],
            ['key' => 'data_reports', 'label' => 'Dokumen laporan', 'value' => Report::whereIn('sponsorship_request_id', (clone $requests)->select('id'))->count(), 'url' => route('sponsor.reports.index')],
        ];
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'min:10', 'confirmed'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = bcrypt($data['password']);
        }

        $user->update($updateData);

        return back()->with('status', 'Profil kamu berhasil diperbarui.');
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);
        return back();
    }

    public function exportPdf()
    {
        $user = request()->user();

        return Pdf::loadView('exports.dashboard', ['user' => $user, 'rows' => $this->snapshotRows($user), 'createdAt' => now()])
            ->download('collabspace-ringkasan.pdf');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new DashboardSnapshotExport($this->snapshotRows(request()->user())), 'collabspace-ringkasan.xlsx');
    }

    private function snapshotRows(User $user): array
    {
        $role = $user->hasRole('super_admin') ? 'super_admin' : ($user->hasRole('ormawa') ? 'ormawa' : 'sponsor');
        $rows = [
            ['Role', $user->getRoleNames()->implode(', ')],
            ['Nama akun', $user->name],
            ['Email', $user->email],
            ['Status akun', $user->account_status],
            ['Email terverifikasi', $user->email_verified_at ? 'Ya' : 'Tidak'],
            ['Dibuat pada', now()->format('Y-m-d H:i:s')],
            ['', ''],
            ['Ringkasan data workspace', 'Jumlah'],
        ];

        foreach ($this->dataSummary($role, $user) as $item) {
            $rows[] = [$item['label'], $item['value']];
        }

        $activityQuery = AuditLog::query()->where('created_at', '>=', now()->subDays(6)->startOfDay());
        if ($role !== 'super_admin') $activityQuery->where('user_id', $user->id);
        $rows[] = ['', ''];
        $rows[] = ['Aktivitas terbaru (7 hari)', 'Waktu'];
        $activities = $activityQuery->latest()->limit(6)->get();
        foreach ($activities as $activity) {
            $rows[] = [str($activity->action)->replace('_', ' ')->headline(), $activity->created_at->format('Y-m-d H:i:s')];
        }
        if ($activities->isEmpty()) $rows[] = ['Tidak ada aktivitas dalam tujuh hari terakhir.', '—'];

        return $rows;
    }

}
