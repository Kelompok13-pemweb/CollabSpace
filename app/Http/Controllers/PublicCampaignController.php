<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicCampaignController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $campaigns = Campaign::query()
            ->where('status', Campaign::STATUS_PUBLISHED)
            ->with(['event', 'sponsorshipItems', 'benefits'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhereHas('event', function ($eventQuery) use ($search) {
                            $eventQuery->where('title', 'like', "%{$search}%")
                                ->orWhere('location', 'like', "%{$search}%")
                                ->orWhere('organizer', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('ormawa.campaigns.public.index', compact('campaigns', 'search'));
    }

    public function show(Campaign $campaign): View
    {
        $user = Auth::user();
        $isPublished = $campaign->status === Campaign::STATUS_PUBLISHED;
        $canPreview = $user && ((int) $user->id === (int) $campaign->user_id || $user->hasRole('super_admin'));

        abort_unless($isPublished || $canPreview, 404);

        $campaign->load(['event', 'sponsorshipItems', 'benefits']);
        $types = $campaign->sponsorshipItems->pluck('type')->unique()->values();
        $recommendations = Campaign::query()
            ->where('status', Campaign::STATUS_PUBLISHED)
            ->whereKeyNot($campaign->id)
            ->with(['event', 'sponsorshipItems'])
            ->withCount(['sponsorshipItems as match_count' => fn ($query) => $query->whereIn('type', $types)])
            ->orderByDesc('match_count')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('ormawa.campaigns.public.show', compact('campaign', 'isPublished', 'recommendations'));
    }
}
