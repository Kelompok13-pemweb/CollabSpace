<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicCampaignController;
use App\Http\Controllers\Ormawa\ReportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AdminReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:3,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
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
    });
    Route::prefix('ormawa')->name('ormawa.')->middleware('role:ormawa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ormawa'])->name('dashboard');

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
        Route::post('campaigns/{campaign}/publish', [CampaignController::class, 'publish'])->name('campaigns.publish');
        Route::post('campaigns/{campaign}/archive', [CampaignController::class, 'archive'])->name('campaigns.archive');
        Route::get('campaigns/{campaign}/proposal/{mode?}', [CampaignController::class, 'proposal'])->whereIn('mode', ['view', 'download'])->name('campaigns.proposal');
    });

    Route::prefix('sponsor')->name('sponsor.')->middleware('role:sponsor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'sponsor'])->name('dashboard');
    });

    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

    Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');
    Route::get('/dashboard/export/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');
    Route::post('/dashboard/import/excel', [DashboardController::class, 'importExcel'])->name('dashboard.import.excel');
});

// Rute publikasi campaign (daftar campaign terbit & detail/pratinjau sesuai aturan akses)
Route::get('/campaigns', [PublicCampaignController::class, 'index'])->name('campaigns.public.index');
Route::get('/campaigns/{campaign:slug}', [PublicCampaignController::class, 'show'])->name('campaigns.public.show');

// PIC modul sponsorship akan memasang controller portal pada route guest ini.
Route::get('/sponsor/guest/{token}', fn () => view('sponsor.guest.portal'))
    ->middleware('sponsor.magic')->name('sponsor.guest.portal');