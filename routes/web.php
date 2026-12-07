<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicCampaignController;
use App\Http\Controllers\Ormawa\ReportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Controllers\SponsorRegisteredController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ormawa\OrganizationVerificationController as OrmawaVerificationController;
use App\Http\Controllers\Admin\OrganizationVerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\CampaignReviewController;

Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:3,1')->name('password.update');
});

// Pendaftaran akun tambahan dapat dilakukan tanpa mengakhiri sesi akun yang sedang aktif.
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1')->name('register.store');

// Tautan verifikasi email bersifat signed, sehingga bisa dipakai saat sesi akun lain aktif.
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'verified', 'account.usable'])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}/preview', [AdminReportController::class, 'preview'])->name('reports.preview');
        Route::get('/reports/{report}/download', [AdminReportController::class, 'download'])->name('reports.download');

    // VERIFIKASI ORMAWA
    Route::get('/verifications', [AdminVerificationController::class, 'index'])
        ->name('verifications');
    Route::post('/verifications/{id}/approve', [AdminVerificationController::class, 'approve'])
        ->name('verifications.approve');
    Route::post('/verifications/{id}/reject', [AdminVerificationController::class, 'reject'])
        ->name('verifications.reject');
    Route::post('/verifications/{id}/revision', [AdminVerificationController::class, 'requestRevision'])
        ->name('verifications.revision');
    Route::get('/verifications/{id}/document', [AdminVerificationController::class, 'downloadDocument'])
        ->name('verifications.document');
    Route::get('/verifications/{id}/document/download', [AdminVerificationController::class, 'downloadDocumentFile'])
        ->name('verifications.document.download');
        Route::get('/campaign-reviews', [CampaignReviewController::class, 'index'])->name('campaign-reviews.index');
        Route::post('/campaign-reviews/{campaign}/approve', [CampaignReviewController::class, 'approve'])->name('campaign-reviews.approve');
        Route::post('/campaign-reviews/{campaign}/revision', [CampaignReviewController::class, 'requestRevision'])->name('campaign-reviews.revision');
        Route::post('/campaign-reviews/{campaign}/reject', [CampaignReviewController::class, 'reject'])->name('campaign-reviews.reject');
        Route::get('/campaign-reviews/{campaign}/proposal/{mode?}', [CampaignController::class, 'proposal'])
            ->whereIn('mode', ['view', 'download'])->name('campaign-reviews.proposal');
    });

    Route::prefix('ormawa')->name('ormawa.')->middleware('role:ormawa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ormawa'])->name('dashboard');

        Route::resource('sponsorship-requests', SponsorshipController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('sponsorship-requests/{sponsorshipRequest}/invite', [SponsorshipController::class, 'invite'])->name('sponsorship-requests.invite');
        Route::post('sponsorship-requests/{sponsorshipRequest}/messages', [SponsorshipController::class, 'sendMessage'])->middleware('throttle:10,1')->name('sponsorship-requests.messages');
        Route::post('sponsorship-requests/{sponsorshipRequest}/magic-link', [SponsorshipController::class, 'renewMagicLink'])->name('sponsorship-requests.magic-link');
        Route::post('sponsorship-requests/{sponsorshipRequest}/offers/{offer}/approve', [SponsorshipController::class, 'approveAsOrmawa'])->name('sponsorship-requests.approve');
        Route::post('sponsorship-requests/{sponsorshipRequest}/ongoing', [SponsorshipController::class, 'markOngoing'])->name('sponsorship-requests.ongoing');
        Route::post('sponsorship-requests/{sponsorshipRequest}/completed', [SponsorshipController::class, 'markCompleted'])->name('sponsorship-requests.completed');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('/reports', [ReportController::class, 'store'])->middleware('throttle:10,1')->name('reports.store');
        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
        Route::get('/reports/{report}/preview', [ReportController::class, 'preview'])->name('reports.preview');
        Route::get('/reports/{report}/download', [ReportController::class, 'download'])->name('reports.download');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

        Route::resource('events', EventController::class)->except(['show']);

        Route::resource('campaigns', CampaignController::class);
        Route::post('campaigns/{campaign}/submit-review', [CampaignController::class, 'submitReview'])->name('campaigns.submit-review');
        Route::post('campaigns/{campaign}/return-to-draft', [CampaignController::class, 'returnToDraft'])->name('campaigns.return-to-draft');
        Route::post('campaigns/{campaign}/archive', [CampaignController::class, 'archive'])->name('campaigns.archive');
        Route::get('campaigns/{campaign}/proposal/{mode?}', [CampaignController::class, 'proposal'])->whereIn('mode', ['view', 'download'])->name('campaigns.proposal');

        // PROFIL ORMAWA
        Route::get('/profile', fn () => redirect()->route('ormawa.dashboard'))
            ->name('profile');

        // VERIFIKASI ORMAWA
        Route::get('/verification', [OrmawaVerificationController::class, 'index'])
            ->name('verification');
        Route::post('/verification', [OrmawaVerificationController::class, 'store'])
            ->name('verification.store');
    });

    Route::prefix('sponsor')->name('sponsor.')->middleware('role:sponsor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'sponsor'])->name('dashboard');
        Route::get('/invitations', [SponsorRegisteredController::class, 'invitations'])->name('invitations.index');
        Route::get('/invitations/{sponsorshipRequest}', [SponsorRegisteredController::class, 'showInvitation'])->name('invitations.show');
        Route::post('/invitations/{sponsorshipRequest}/messages', [SponsorRegisteredController::class, 'sendMessage'])->middleware('throttle:10,1')->name('invitations.messages');
        Route::post('/invitations/{sponsorshipRequest}/offers', [SponsorRegisteredController::class, 'counterOffer'])->middleware('throttle:5,1')->name('invitations.offers');
        Route::post('/invitations/{sponsorshipRequest}/approve', [SponsorRegisteredController::class, 'approve'])->middleware('throttle:5,1')->name('invitations.approve');
        Route::post('/invitations/{sponsorshipRequest}/reject', [SponsorRegisteredController::class, 'reject'])->middleware('throttle:5,1')->name('invitations.reject');
        Route::get('/invitations/{sponsorshipRequest}/proposal/{mode}', [SponsorRegisteredController::class, 'proposal'])->whereIn('mode', ['preview', 'download'])->name('invitations.proposal');
        Route::get('/partnerships', [SponsorRegisteredController::class, 'partnerships'])->name('partnerships.index');
        Route::get('/partnerships/{sponsorshipRequest}', [SponsorRegisteredController::class, 'showPartnership'])->name('partnerships.show');
        Route::get('/reports', [SponsorRegisteredController::class, 'reports'])->name('reports.index');
        Route::get('/reports/{report}/preview', [SponsorRegisteredController::class, 'previewReport'])->name('reports.preview');
        Route::get('/reports/{report}/download', [SponsorRegisteredController::class, 'downloadReport'])->name('reports.download');
    });

    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/notifications/read-all', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read-all');

});

// Rute publikasi campaign (daftar campaign terbit & detail/pratinjau sesuai aturan akses)
Route::get('/campaigns', [PublicCampaignController::class, 'index'])->name('campaigns.public.index');
Route::get('/campaigns/{campaign:slug}', [PublicCampaignController::class, 'show'])->name('campaigns.public.show');

Route::get('/sponsor/guest/{token}', [SponsorshipController::class, 'portal'])
    ->middleware(['sponsor.magic', 'throttle:30,1'])->name('sponsor.guest.portal');
Route::get('/sponsor/guest/{token}/proposal', [SponsorshipController::class, 'guestProposal'])->middleware(['sponsor.magic', 'throttle:30,1'])->name('sponsor.guest.proposal');
Route::get('/sponsor/guest/{token}/reports/{report}/preview', [SponsorshipController::class, 'guestReportPreview'])->middleware(['sponsor.magic', 'throttle:30,1'])->name('sponsor.guest.reports.preview');
Route::get('/sponsor/guest/{token}/reports/{report}/download', [SponsorshipController::class, 'guestReportDownload'])->middleware(['sponsor.magic', 'throttle:30,1'])->name('sponsor.guest.reports.download');
Route::post('/sponsor/guest/{token}/messages', [SponsorshipController::class, 'guestMessage'])->middleware(['sponsor.magic', 'throttle:10,1'])->name('sponsor.guest.messages');
Route::post('/sponsor/guest/{token}/offers', [SponsorshipController::class, 'guestOffer'])->middleware(['sponsor.magic', 'throttle:5,1'])->name('sponsor.guest.offers');
Route::post('/sponsor/guest/{token}/approve', [SponsorshipController::class, 'guestApprove'])->middleware(['sponsor.magic', 'throttle:5,1'])->name('sponsor.guest.approve');
Route::post('/sponsor/guest/{token}/reject', [SponsorshipController::class, 'guestReject'])->middleware(['sponsor.magic', 'throttle:5,1'])->name('sponsor.guest.reject');
