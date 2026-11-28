<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ormawa\OrganizationProfileController;
use App\Http\Controllers\Ormawa\OrganizationVerificationController as OrmawaVerificationController;
use App\Http\Controllers\Admin\OrganizationVerificationController as AdminVerificationController;

Route::get('/', function () {
    return view('welcome');
});

// ROUTE ORMAWA
Route::prefix('ormawa')->name('ormawa.')->group(function () {
    Route::get('/profile', [OrganizationProfileController::class, 'index'])
        ->name('profile');

    Route::post('/profile', [OrganizationProfileController::class, 'store'])
        ->name('profile.store');

    Route::get('/verification', [OrmawaVerificationController::class, 'index'])
        ->name('verification');

    Route::post('/verification', [OrmawaVerificationController::class, 'store'])
        ->name('verification.store');
});

// ROUTE ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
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
});