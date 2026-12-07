<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Event;
use App\Models\OrganizationVerification;
use App\Models\OrganizationProfile;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Rules\MaxPlainTextLength;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private function dashboard(string $role, string $view): View
    {
        $user = request()->user();
        $period = request()->query('period', 'weekly');
        abort_unless(in_array($period, ['weekly', 'monthly', 'yearly'], true), 404);
        $logs = AuditLog::query()->with('user:id,name');
        if ($role !== 'super_admin') {
            $logs->where('user_id', $user->id);
        }
        [$chartSeries, $activityLabels] = $this->activitySeries($logs, $period);
        $recentActivity = (clone $logs)->latest()->limit(6)->get();

        $stats = match ($role) {
            'super_admin' => [
                ['key' => 'stat_users_active', 'label' => 'Pengguna aktif', 'value' => User::where('account_status', User::ACCOUNT_ACTIVE)->count(), 'trend' => 'Akun dengan akses aktif'],
                ['key' => 'stat_verification_pending', 'label' => 'Menunggu verifikasi', 'value' => OrganizationVerification::whereIn('status', ['pending', 'revision_requested'])->count(), 'trend' => 'Perlu ditinjau admin'],
                ['key' => 'stat_campaigns_published', 'label' => 'Campaign aktif', 'value' => Campaign::where('status', Campaign::STATUS_PUBLISHED)->count(), 'trend' => 'Campaign terbit'],
                ['key' => 'stat_partnerships_active', 'label' => 'Kemitraan berjalan', 'value' => SponsorshipRequest::whereIn('status', ['agreed', 'ongoing'])->count(), 'trend' => 'Disepakati atau berlangsung'],
            ],
            'ormawa' => [
                ['key' => 'stat_campaigns', 'label' => 'Campaign', 'value' => Campaign::where('user_id', $user->id)->count(), 'trend' => 'Semua status campaign'],
                ['key' => 'stat_invitations_pending', 'label' => 'Proposal masuk', 'value' => SponsorshipRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'negotiating'])->count(), 'trend' => 'Menunggu respons sponsor'],
                ['key' => 'stat_partnerships_active', 'label' => 'Kemitraan aktif', 'value' => SponsorshipRequest::where('user_id', $user->id)->whereIn('status', ['agreed', 'ongoing'])->count(), 'trend' => 'Disepakati atau berlangsung'],
                ['key' => 'stat_support_value', 'label' => 'Nilai dukungan', 'value' => 'Rp'.number_format((int) SponsorshipRequest::query()->where('user_id', $user->id)->whereIn('status', ['agreed', 'ongoing', 'completed'])->with('latestOffer')->get()->sum(fn ($item) => $item->latestOffer?->amount ?? 0), 0, ',', '.'), 'trend' => 'Nilai terms kemitraan disepakati'],
            ],
            default => [],
        };

        return view($view, [
            'roleLabel' => match ($role) {
                'super_admin' => 'Super Admin', 'ormawa' => 'Ormawa', default => 'Sponsor'
            },
            'stats' => $stats,
            'chartSeries' => $chartSeries,
            'activityPeriod' => $period,
            'recentActivity' => $recentActivity,
            'accountStatus' => $user->account_status,
            'emailVerified' => (bool) $user->email_verified_at,
            'activityLabels' => $activityLabels,
            'dataSummary' => $this->dataSummary($role, $user),
            'organizationVerification' => $role === 'ormawa'
                ? $user->organizationProfile()->with('verification')->first()?->verification
                : null,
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
        $period = request()->query('period', 'weekly');
        abort_unless(in_array($period, ['weekly', 'monthly', 'yearly'], true), 404);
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
            'chartSeries' => $this->activityFor(request()->user(), $period),
            'activityPeriod' => $period,
            'recentActivity' => AuditLog::with('user:id,name')->where('user_id', request()->user()->id)->latest()->limit(6)->get(),
            'accountStatus' => request()->user()->account_status,
            'emailVerified' => (bool) request()->user()->email_verified_at,
            'activityLabels' => $this->activityLabels($period),
            'dataSummary' => $this->dataSummary('sponsor', request()->user()),
            'latestInvitations' => $latestInvitations,
            'latestPartnerships' => $latestPartnerships,
        ]);
    }

    private function activityFor(User $user, string $period): array
    {
        return $this->activitySeries(AuditLog::query()->where('user_id', $user->id), $period)[0];
    }

    private function activitySeries($query, string $period): array
    {
        $labels = $this->activityLabels($period);
        $buckets = $period === 'weekly'
            ? collect(range(6, 0))->map(fn ($n) => [now()->subDays($n)->startOfDay(), now()->subDays($n)->endOfDay()])
            : ($period === 'monthly'
                ? collect(range(29, 0))->map(fn ($n) => [now()->subDays($n)->startOfDay(), now()->subDays($n)->endOfDay()])
                : collect(range(11, 0))->map(fn ($n) => [now()->subMonthsNoOverflow($n)->startOfMonth(), now()->subMonthsNoOverflow($n)->endOfMonth()]));
        $series = $buckets->map(fn ($range) => (clone $query)->whereBetween('created_at', $range)->count())->all();

        return [$series, $labels];
    }

    private function activityLabels(string $period): array
    {
        if ($period === 'yearly') {
            return collect(range(11, 0))->map(fn ($n) => now()->subMonthsNoOverflow($n)->locale('id')->isoFormat('MMM'))->all();
        }

        $days = $period === 'weekly' ? 6 : 29;
        return collect(range($days, 0))->map(fn ($n) => now()->subDays($n)->locale('id')->isoFormat($period === 'weekly' ? 'dd' : 'D MMM'))->all();
    }

    private function dataSummary(string $role, User $user): array
    {
        if ($role === 'super_admin') {
            return [
                ['key' => 'data_verifications', 'label' => 'Verifikasi organisasi menunggu', 'value' => OrganizationVerification::whereIn('status', ['pending', 'revision_requested'])->count(), 'url' => route('admin.verifications')],
                ['key' => 'data_campaign_reviews', 'label' => 'Campaign menunggu review', 'value' => Campaign::where('status', Campaign::STATUS_PENDING_REVIEW)->count(), 'url' => route('admin.campaign-reviews.index')],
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
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'min:10', 'confirmed'],
        ];
        if ($user->hasRole('ormawa')) {
            $rules += [
                'legal_name' => ['required', 'string', 'max:255'],
                'organization_type' => ['required', 'string', 'max:100'],
                'campus_unit' => ['required', 'string', 'max:255'],
                'contact' => ['required', 'string', 'max:100'],
                'supporting_data' => ['nullable', 'string', 'max:15000', new MaxPlainTextLength(5000, 'Data pendukung')],
                'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ];
        }
        $data = $request->validate($rules);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = bcrypt($data['password']);
        }

        $user->update($updateData);

        if ($user->hasRole('ormawa')) {
            $profile = OrganizationProfile::updateOrCreate(
                ['user_id' => $user->id],
                collect($data)->only(['legal_name', 'organization_type', 'campus_unit', 'contact', 'supporting_data'])->all()
            );
            $verification = $profile->verification;
            if (! $verification || $verification->status === OrganizationVerification::STATUS_REVISION_REQUESTED) {
                $verification = $profile->verification()->updateOrCreate(
                    ['organization_profile_id' => $profile->id],
                    ['status' => OrganizationVerification::STATUS_PENDING, 'verification_notes' => null, 'reviewed_at' => null, 'verified_by' => null]
                );
            }
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('verification-documents', 'local');
                $verification?->update(['document_path' => $documentPath]);
            }
        }

        return back()->with('status', $user->hasRole('ormawa') ? 'Profil akun dan data organisasi berhasil disimpan.' : 'Profil kamu berhasil diperbarui.');
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }

}
