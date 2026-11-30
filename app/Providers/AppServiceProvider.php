<?php

namespace App\Providers;

use App\Models\SponsorshipRequest;
use App\Models\Campaign;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Siapkan data notifikasi di provider agar layout tetap fokus pada tampilan.
        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $pendingCampaignReviewCount = $user?->hasRole('super_admin')
                ? Campaign::where('status', Campaign::STATUS_PENDING_REVIEW)->count()
                : 0;
            $unreadNotificationCount = $user?->unreadNotifications()->count() ?? 0;

            $view->with([
                'unreadNotificationCount' => $unreadNotificationCount + $pendingCampaignReviewCount,
                'pendingCampaignReviewCount' => $pendingCampaignReviewCount,
                'latestNotifications' => $user?->notifications()->latest()->limit(6)->get() ?? collect(),
            ]);
        });

        // Hitung undangan sponsor sekali saat partial sidebar dirender.
        View::composer('layouts.partials.sidebar-sponsor', function ($view): void {
            $email = auth()->user()?->email;
            $count = $email
                ? SponsorshipRequest::query()
                    ->whereRaw('LOWER(sponsor_email) = ?', [mb_strtolower($email)])
                    ->whereIn('status', ['pending', 'negotiating'])
                    ->count()
                : 0;

            $view->with('sponsorInvitationCount', $count);
        });
    }
}
